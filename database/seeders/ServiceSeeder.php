<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Консультация и подготовка эскиза',
                'description' => 'Обсуждение идеи, места, размера и подготовка эскиза',
                'duration' => 30,
                'price' => 0.00,
            ],
            [
                'name' => 'Татуировка (мини)',
                'description' => 'Небольшая татуировка до ~5 см, простая графика',
                'duration' => 60,
                'price' => 3000.00,
            ],
            [
                'name' => 'Татуировка (средняя)',
                'description' => 'Проработка деталей, линия/тени, индивидуальный эскиз',
                'duration' => 180,
                'price' => 9000.00,
            ],
            [
                'name' => 'Татуировка (сеанс 5 часов)',
                'description' => 'Большой сеанс для масштабных работ',
                'duration' => 300,
                'price' => 15000.00,
            ],
            [
                'name' => 'Коррекция / обновление',
                'description' => 'Освежить татуировку, подправить линии или тени',
                'duration' => 90,
                'price' => 4500.00,
            ],
            [
                'name' => 'Перекрытие (cover-up)',
                'description' => 'Перекрытие старой татуировки новым дизайном (оценка по фото/консультации)',
                'duration' => 240,
                'price' => 12000.00,
            ],
        ];
        
        foreach ($services as $service) {
            Service::create($service);
        }
    }
}