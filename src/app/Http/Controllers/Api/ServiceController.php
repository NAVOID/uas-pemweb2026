<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of services.
     */
    public function index()
    {
        $services = [
            [
                'id' => 1,
                'name' => 'Stylish Hair Cut',
                'description' => 'Professional hair cutting service with the latest styles and techniques.',
                'price' => 50000,
                'duration' => '30 minutes',
                'icon' => 'flaticon-healthcare-and-medical'
            ],
            [
                'id' => 2,
                'name' => 'Body Massage',
                'description' => 'Relaxing body massage to relieve stress and tension.',
                'price' => 75000,
                'duration' => '60 minutes',
                'icon' => 'flaticon-fitness'
            ],
            [
                'id' => 3,
                'name' => 'Beard Style',
                'description' => 'Expert beard trimming and styling services.',
                'price' => 35000,
                'duration' => '20 minutes',
                'icon' => 'flaticon-clock'
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $services,
            'message' => 'Services retrieved successfully'
        ], 200);
    }

    /**
     * Display a specific service.
     */
    public function show($id)
    {
        $services = [
            1 => [
                'id' => 1,
                'name' => 'Stylish Hair Cut',
                'description' => 'Professional hair cutting service with the latest styles and techniques.',
                'price' => 50000,
                'duration' => '30 minutes',
                'icon' => 'flaticon-healthcare-and-medical',
                'details' => 'Our experienced barbers provide the best hair cutting service with modern techniques and equipment.'
            ],
            2 => [
                'id' => 2,
                'name' => 'Body Massage',
                'description' => 'Relaxing body massage to relieve stress and tension.',
                'price' => 75000,
                'duration' => '60 minutes',
                'icon' => 'flaticon-fitness',
                'details' => 'Professional massage therapy to help you relax and rejuvenate.'
            ],
            3 => [
                'id' => 3,
                'name' => 'Beard Style',
                'description' => 'Expert beard trimming and styling services.',
                'price' => 35000,
                'duration' => '20 minutes',
                'icon' => 'flaticon-clock',
                'details' => 'Get the perfect beard style from our expert barbers.'
            ]
        ];

        if (isset($services[$id])) {
            return response()->json([
                'success' => true,
                'data' => $services[$id],
                'message' => 'Service retrieved successfully'
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Service not found'
        ], 404);
    }
}
