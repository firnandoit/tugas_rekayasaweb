<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TestimonialController extends CrudController
{
    protected function modelClass(): string
    {
        return Testimonial::class;
    }

    protected function config(): array
    {
        return [
            'title' => 'Testimoni',
            'description' => 'Kesan dan pesan alumni madrasah.',
            'route' => 'admin.testimonials',
            'permission' => 'testimonial',
            'upload_dir' => 'testimonials',
            'search' => ['name', 'message'],
            'order' => ['created_at', 'desc'],
            'columns' => [
                ['label' => 'Foto', 'key' => 'photo', 'type' => 'image'],
                ['label' => 'Nama', 'key' => 'name'],
                ['label' => 'Tahun Lulus', 'key' => 'graduation_year'],
                ['label' => 'Pesan', 'key' => 'message'],
            ],
            'fields' => [
                ['name' => 'name', 'label' => 'Nama Alumni', 'type' => 'text', 'required' => true, 'rules' => 'required|string|max:255'],
                ['name' => 'graduation_year', 'label' => 'Tahun Lulus', 'type' => 'text'],
                ['name' => 'message', 'label' => 'Pesan / Testimoni', 'type' => 'textarea', 'required' => true, 'rules' => 'required|string', 'rows' => 5],
                ['name' => 'photo', 'label' => 'Foto', 'type' => 'image', 'rules' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'],
            ],
        ];
    }
}
