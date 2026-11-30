<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ImageUploader;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

abstract class CrudController extends Controller
{
    abstract protected function modelClass(): string;

    /**
     * Admin module definition: title, route name prefix, table columns and form fields.
     */
    abstract protected function config(): array;

    public function index(Request $request): View
    {
        $config = $this->config();
        $items = $this->query($request)->paginate(10)->appends($request->except(['partial', 'page']));

        if ($request->boolean('partial')) {
            return view('admin.crud.table', compact('config', 'items'));
        }

        return view('admin.crud.index', compact('config', 'items'));
    }

    public function create(): View
    {
        $config = $this->config();
        $record = null;

        return view('admin.crud.form', compact('config', 'record'));
    }

    public function edit(int $id): View
    {
        $config = $this->config();
        $record = $this->modelClass()::findOrFail($id);
        $this->authorizeRecord($record);

        return view('admin.crud.form', compact('config', 'record'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules($request, null));
        $data = $this->applyUploads($request, $data, null);
        $data = $this->beforeSave($data, null, $request);

        $record = $this->modelClass()::create($data);

        $this->afterSave($record, $request);

        return response()->json(['message' => 'Data berhasil ditambahkan.']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $record = $this->modelClass()::findOrFail($id);
        $this->authorizeRecord($record);

        $data = $request->validate($this->rules($request, $record));
        $data = $this->applyUploads($request, $data, $record);
        $data = $this->beforeSave($data, $record, $request);

        $record->update($data);

        $this->afterSave($record, $request);

        return response()->json(['message' => 'Data berhasil diperbarui.']);
    }

    public function destroy(int $id): JsonResponse
    {
        $record = $this->modelClass()::findOrFail($id);

        $this->authorizeRecord($record);
        $this->beforeDelete($record);

        foreach ($this->config()['fields'] as $field) {
            if (in_array($field['type'] ?? 'text', ['image', 'file'], true)) {
                ImageUploader::delete($record->{$field['name']});
            }
        }

        $record->delete();

        return response()->json(['message' => 'Data berhasil dihapus.']);
    }

    protected function query(Request $request)
    {
        $config = $this->config();
        $query = $this->modelClass()::query()->with($config['with'] ?? []);

        if (! empty($config['with_count'])) {
            $query->withCount($config['with_count']);
        }

        if (! empty($config['search']) && ($term = trim((string) $request->input('q')))) {
            $query->where(function ($inner) use ($config, $term) {
                foreach ($config['search'] as $column) {
                    $inner->orWhere($column, 'like', '%'.$term.'%');
                }
            });
        }

        foreach ($config['filters'] ?? [] as $input => $column) {
            if (($value = $request->input($input)) !== null && $value !== '') {
                $query->where($column, $value);
            }
        }

        [$column, $direction] = $config['order'] ?? ['created_at', 'desc'];

        return $query->orderBy($column, $direction);
    }

    protected function rules(Request $request, ?Model $record): array
    {
        $rules = [];

        foreach ($this->config()['fields'] as $field) {
            if (($field['type'] ?? 'text') === 'password') {
                $rules[$field['name']] = $record ? 'nullable|string|min:8' : 'required|string|min:8';

                continue;
            }

            $rules[$field['name']] = $field['rules'] ?? (($field['required'] ?? false) ? 'required' : 'nullable');
        }

        return $rules;
    }

    protected function applyUploads(Request $request, array $data, ?Model $record): array
    {
        foreach ($this->config()['fields'] as $field) {
            $type = $field['type'] ?? 'text';

            if (! in_array($type, ['image', 'file'], true)) {
                continue;
            }

            $name = $field['name'];

            if ($request->hasFile($name)) {
                ImageUploader::delete($record?->{$name});
                $data[$name] = $type === 'image'
                    ? ImageUploader::store($request->file($name), $field['dir'] ?? $this->config()['upload_dir'])
                    : ImageUploader::storeFile($request->file($name), $field['dir'] ?? $this->config()['upload_dir']);
            } elseif ($request->boolean('remove_'.$name)) {
                ImageUploader::delete($record?->{$name});
                $data[$name] = null;
            }
        }

        return $data;
    }

    protected function beforeSave(array $data, ?Model $record, Request $request): array
    {
        return $data;
    }

    protected function afterSave(Model $record, Request $request): void
    {
        //
    }

    protected function beforeDelete(Model $record): void
    {
        //
    }

    protected function authorizeRecord(Model $record): void
    {
        //
    }

    protected function slugify(string $value, ?Model $record = null): string
    {
        $base = Str::slug($value) ?: Str::random(8);
        $slug = $base;
        $model = $this->modelClass();
        $index = 2;

        while ($model::query()->where('slug', $slug)->when($record, fn ($query) => $query->whereKeyNot($record->getKey()))->exists()) {
            $slug = $base.'-'.$index++;
        }

        return $slug;
    }
}
