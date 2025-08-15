<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Schedule;
use App\Models\Video;
use App\Models\Room;
use Carbon\Carbon;

class DisplayController extends Controller
{
    public function index(Request $request)
    {
        $poli = $request->get('poli', 'semua');
        $room = $request->get('room', 'semua');
        
        // Get today's schedules for specific poli and room
        $today = Carbon::now()->format('l');
        $currentTime = Carbon::now()->format('H:i:s');
        $dayInIndonesian = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        
        $schedulesQuery = Schedule::with(['doctor', 'roomDetail'])
            ->where('day', $dayInIndonesian[$today])
            ->where('is_active', true)
            ->where('end_time', '>=', $currentTime);
            
        // Filter by poli
        if ($poli !== 'semua') {
            $schedulesQuery->whereHas('doctor', function($query) use ($poli) {
                $query->where('poli', $poli)->where('is_active', true);
            });
        } else {
            $schedulesQuery->whereHas('doctor', function($query) {
                $query->where('is_active', true);
            });
        }
        
        // Filter by room
        if ($room !== 'semua') {
            $schedulesQuery->where('room', $room);
        }
        
        $schedules = $schedulesQuery->orderBy('start_time')->get();
        
        // Get videos for this poli
        $videosQuery = Video::active()->ordered();
        if ($poli !== 'semua') {
            $videosQuery->byPoli($poli);
        }
        $videos = $videosQuery->get();
        
        // Get available rooms for selector
        $rooms = Room::where('is_active', true)->orderBy('name')->get();
        
        return view('display.index', compact('schedules', 'videos', 'poli', 'room', 'rooms'));
    }
    
    public function api(Request $request)
    {
        $poli = $request->get('poli', 'semua');
        $room = $request->get('room', 'semua');
        
        $today = Carbon::now()->format('l');
        $currentTime = Carbon::now()->format('H:i:s');
        $dayInIndonesian = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        
        $schedulesQuery = Schedule::with(['doctor', 'roomDetail'])
            ->where('day', $dayInIndonesian[$today])
            ->where('is_active', true)
            ->where('end_time', '>=', $currentTime);
            
        // Filter by poli
        if ($poli !== 'semua') {
            $schedulesQuery->whereHas('doctor', function($query) use ($poli) {
                $query->where('poli', $poli)->where('is_active', true);
            });
        } else {
            $schedulesQuery->whereHas('doctor', function($query) {
                $query->where('is_active', true);
            });
        }
        
        // Filter by room
        if ($room !== 'semua') {
            $schedulesQuery->where('room', $room);
        }
        
        $schedules = $schedulesQuery->orderBy('start_time')->get();
        
        $videosQuery = Video::active()->ordered();
        if ($poli !== 'semua') {
            $videosQuery->byPoli($poli);
        }
        $videos = $videosQuery->get();
        
        return response()->json([
            'schedules' => $schedules,
            'videos' => $videos,
            'current_time' => Carbon::now()->format('H:i:s'),
            'current_date' => Carbon::now()->format('d/m/Y')
        ]);
    }
    
    public function dualSlide(Request $request)
    {
        $poli1 = $request->get('poli1', 'semua');
        $poli2 = $request->get('poli2', 'semua');
        $room = $request->get('room', 'semua');
        
        // Get today's schedules
        $today = Carbon::now()->format('l');
        $currentTime = Carbon::now()->format('H:i:s');
        $dayInIndonesian = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        
        // Get schedules for slide 1 (poli1)
        $schedulesQuery1 = Schedule::with(['doctor', 'roomDetail'])
            ->where('day', $dayInIndonesian[$today])
            ->where('is_active', true)
            ->where('start_time', '<=', $currentTime)
            ->where('end_time', '>=', $currentTime);
            
        if ($poli1 !== 'semua') {
            $schedulesQuery1->whereHas('doctor', function($query) use ($poli1) {
                $query->where('poli', $poli1)->where('is_active', true);
            });
        } else {
            $schedulesQuery1->whereHas('doctor', function($query) {
                $query->where('is_active', true);
            });
        }
        
        if ($room !== 'semua') {
            $schedulesQuery1->where('room', $room);
        }
        
        $schedulesSlide1 = $schedulesQuery1->orderBy('start_time')->get();
        
        // Get schedules for slide 2 (poli2)
        $schedulesQuery2 = Schedule::with(['doctor', 'roomDetail'])
            ->where('day', $dayInIndonesian[$today])
            ->where('is_active', true)
            ->where('start_time', '<=', $currentTime)
            ->where('end_time', '>=', $currentTime);
            
        if ($poli2 !== 'semua') {
            $schedulesQuery2->whereHas('doctor', function($query) use ($poli2) {
                $query->where('poli', $poli2)->where('is_active', true);
            });
        } else {
            $schedulesQuery2->whereHas('doctor', function($query) {
                $query->where('is_active', true);
            });
        }
        
        if ($room !== 'semua') {
            $schedulesQuery2->where('room', $room);
        }
        
        $schedulesSlide2 = $schedulesQuery2->orderBy('start_time')->get();
        
        // Get doctors currently on duty (untuk card keterangan)
        $currentDoctorsQuery = Schedule::with(['doctor', 'roomDetail'])
            ->where('day', $dayInIndonesian[$today])
            ->where('is_active', true)
            ->where('start_time', '<=', $currentTime)
            ->where('end_time', '>=', $currentTime)
            ->whereHas('doctor', function($query) {
                $query->where('is_active', true);
            });
            
        $currentDoctors = $currentDoctorsQuery->orderBy('start_time')->get();
        
        // Get videos
        $videosQuery = Video::active()->ordered();
        if ($poli1 !== 'semua') {
            $videosQuery->byPoli($poli1);
        } elseif ($poli2 !== 'semua') {
            $videosQuery->byPoli($poli2);
        }
        $videos = $videosQuery->get();
        
        // Get available rooms for selector
        $rooms = Room::where('is_active', true)->orderBy('name')->get();
        
        return view('display.dual-slide', compact('schedulesSlide1', 'schedulesSlide2', 'currentDoctors', 'videos', 'poli1', 'poli2', 'room', 'rooms'));
    }
    
    public function dualSlideApi(Request $request)
    {
        $poli1 = $request->get('poli1', 'semua');
        $poli2 = $request->get('poli2', 'semua');
        $room = $request->get('room', 'semua');
        
        $today = Carbon::now()->format('l');
        $currentTime = Carbon::now()->format('H:i:s');
        $dayInIndonesian = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        
        // Get schedules for slide 1 (poli1)
        $schedulesQuery1 = Schedule::with(['doctor', 'roomDetail'])
            ->where('day', $dayInIndonesian[$today])
            ->where('is_active', true)
            ->where('end_time', '>=', $currentTime);
            
        if ($poli1 !== 'semua') {
            $schedulesQuery1->whereHas('doctor', function($query) use ($poli1) {
                $query->where('poli', $poli1)->where('is_active', true);
            });
        } else {
            $schedulesQuery1->whereHas('doctor', function($query) {
                $query->where('is_active', true);
            });
        }
        
        if ($room !== 'semua') {
            $schedulesQuery1->where('room', $room);
        }
        
        $schedulesSlide1 = $schedulesQuery1->orderBy('start_time')->get();
        
        // Get schedules for slide 2 (poli2)
        $schedulesQuery2 = Schedule::with(['doctor', 'roomDetail'])
            ->where('day', $dayInIndonesian[$today])
            ->where('is_active', true)
            ->where('end_time', '>=', $currentTime);
            
        if ($poli2 !== 'semua') {
            $schedulesQuery2->whereHas('doctor', function($query) use ($poli2) {
                $query->where('poli', $poli2)->where('is_active', true);
            });
        } else {
            $schedulesQuery2->whereHas('doctor', function($query) {
                $query->where('is_active', true);
            });
        }
        
        if ($room !== 'semua') {
            $schedulesQuery2->where('room', $room);
        }
        
        $schedulesSlide2 = $schedulesQuery2->orderBy('start_time')->get();
        
        $videosQuery = Video::active()->ordered();
        if ($poli1 !== 'semua') {
            $videosQuery->byPoli($poli1);
        } elseif ($poli2 !== 'semua') {
            $videosQuery->byPoli($poli2);
        }
        $videos = $videosQuery->get();
        
        return response()->json([
            'schedulesSlide1' => $schedulesSlide1,
            'schedulesSlide2' => $schedulesSlide2,
            'videos' => $videos,
            'current_time' => Carbon::now()->format('H:i:s'),
            'current_date' => Carbon::now()->format('d/m/Y')
        ]);
    }
}
