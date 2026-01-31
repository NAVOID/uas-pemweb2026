<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of appointments (for authenticated users).
     */
    public function index(Request $request)
    {
        // Here you would typically query the database
        // For now, returning mock data
        
        $appointments = [
            [
                'id' => 1,
                'user_id' => $request->user()?->id,
                'service_id' => 1,
                'service_name' => 'Stylish Hair Cut',
                'appointment_date' => '2026-02-05',
                'appointment_time' => '10:00',
                'status' => 'confirmed',
                'price' => 50000
            ],
            [
                'id' => 2,
                'user_id' => $request->user()?->id,
                'service_id' => 2,
                'service_name' => 'Body Massage',
                'appointment_date' => '2026-02-10',
                'appointment_time' => '14:00',
                'status' => 'pending',
                'price' => 75000
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $appointments,
            'message' => 'Appointments retrieved successfully'
        ], 200);
    }

    /**
     * Display a specific appointment.
     */
    public function show($id)
    {
        // Mock data
        $appointment = [
            'id' => $id,
            'service_id' => 1,
            'service_name' => 'Stylish Hair Cut',
            'appointment_date' => '2026-02-05',
            'appointment_time' => '10:00',
            'status' => 'confirmed',
            'price' => 50000,
            'customer_name' => 'John Doe',
            'customer_email' => 'john@example.com',
            'customer_phone' => '08123456789',
            'notes' => 'Please prepare for standard haircut'
        ];

        return response()->json([
            'success' => true,
            'data' => $appointment,
            'message' => 'Appointment retrieved successfully'
        ], 200);
    }

    /**
     * Store a new appointment booking.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|integer|min:1|max:3',
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required|date_format:H:i',
            'customer_name' => 'required|string|min:2|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|min:10',
            'notes' => 'nullable|string|max:500'
        ]);

        // Here you would typically save to database
        // For now, returning mock response

        $services = [
            1 => ['name' => 'Stylish Hair Cut', 'price' => 50000],
            2 => ['name' => 'Body Massage', 'price' => 75000],
            3 => ['name' => 'Beard Style', 'price' => 35000]
        ];

        $service = $services[$validated['service_id']];

        return response()->json([
            'success' => true,
            'message' => 'Appointment booked successfully! We will confirm your booking soon.',
            'data' => [
                'id' => rand(1, 1000),
                'service_name' => $service['name'],
                'appointment_date' => $validated['appointment_date'],
                'appointment_time' => $validated['appointment_time'],
                'price' => $service['price'],
                'status' => 'pending',
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'confirmation_sent' => true
            ]
        ], 201);
    }

    /**
     * Update an appointment (for authenticated users).
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'appointment_date' => 'nullable|date|after:today',
            'appointment_time' => 'nullable|date_format:H:i',
            'status' => 'nullable|in:pending,confirmed,cancelled',
            'notes' => 'nullable|string|max:500'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Appointment updated successfully',
            'data' => [
                'id' => $id,
                ...$validated
            ]
        ], 200);
    }

    /**
     * Delete an appointment (for authenticated users).
     */
    public function destroy($id)
    {
        // Here you would typically delete from database

        return response()->json([
            'success' => true,
            'message' => 'Appointment cancelled successfully'
        ], 200);
    }
}
