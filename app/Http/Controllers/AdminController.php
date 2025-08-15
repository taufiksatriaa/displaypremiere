<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Schedule;
use App\Models\Video;
use App\Models\Room;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $doctorsCount = Doctor::count();
        $schedulesCount = Schedule::count();
        $videosCount = Video::count();
        
        // Get today's schedules count
        $today = Carbon::now()->format('l');
        $dayInIndonesian = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        
        $todaySchedules = Schedule::with('doctor')
            ->whereHas('doctor', function($query) {
                $query->where('is_active', true);
            })
            ->where('day', $dayInIndonesian[$today])
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get();
            
        $todaySchedulesCount = $todaySchedules->count();
        
        // Get active videos
        $activeVideos = Video::where('is_active', true)
            ->orderBy('order')
            ->get();
        
        return view('admin.dashboard', compact('doctorsCount', 'schedulesCount', 'videosCount', 'todaySchedulesCount', 'todaySchedules', 'activeVideos'));
    }
    
    // Doctor Management
    public function doctors()
    {
        $doctors = Doctor::paginate(10);
        return view('admin.doctors.index', compact('doctors'));
    }
    
    public function createDoctor()
    {
        return view('admin.doctors.create');
    }
    
    public function storeDoctor(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'poli' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:20480'
        ]);
        
        $data = $request->only(['name', 'specialization', 'poli']);
        
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('doctors', 'public');
        }
        
        Doctor::create($data);
        
        return redirect()->route('admin.doctors.index')->with('success', 'Dokter berhasil ditambahkan');
    }
    
    public function editDoctor(Doctor $doctor)
    {
        return view('admin.doctors.edit', compact('doctor'));
    }
    
    public function updateDoctor(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'poli' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:20480'
        ]);
        
        $data = $request->only(['name', 'specialization', 'poli']);
        
        if ($request->hasFile('photo')) {
            if ($doctor->photo) {
                Storage::disk('public')->delete($doctor->photo);
            }
            $data['photo'] = $request->file('photo')->store('doctors', 'public');
        }
        
        $doctor->update($data);
        
        return redirect()->route('admin.doctors.index')->with('success', 'Dokter berhasil diupdate');
    }
    
    public function showDoctor(Doctor $doctor)
    {
        return view('admin.doctors.show', compact('doctor'));
    }
    
    public function deleteDoctor(Doctor $doctor)
    {
        if ($doctor->photo) {
            Storage::disk('public')->delete($doctor->photo);
        }
        
        $doctor->delete();
        
        return redirect()->route('admin.doctors.index')->with('success', 'Dokter berhasil dihapus');
    }
    
    // Schedule Management
    public function schedules()
    {
        $schedules = Schedule::with('doctor')->paginate(10);
        return view('admin.schedules.index', compact('schedules'));
    }
    
    public function createSchedule()
    {
        $doctors = Doctor::where('is_active', true)->get();
        return view('admin.schedules.create', compact('doctors'));
    }
    
    public function storeSchedule(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'day' => 'required|string',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);
        
        Schedule::create($request->all());
        
        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil ditambahkan');
    }
    
    public function editSchedule(Schedule $schedule)
    {
        $doctors = Doctor::where('is_active', true)->get();
        return view('admin.schedules.edit', compact('schedule', 'doctors'));
    }
    
    public function updateSchedule(Request $request, Schedule $schedule)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'day' => 'required|string',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);
        
        $schedule->update($request->all());
        
        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diupdate');
    }
    
    public function showSchedule(Schedule $schedule)
    {
        $schedule->load('doctor');
        return view('admin.schedules.show', compact('schedule'));
    }
    
    public function deleteSchedule(Schedule $schedule)
    {
        $schedule->delete();
        
        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil dihapus');
    }
    
    // Video Management
    public function videos()
    {
        $videos = Video::paginate(10);
        return view('admin.videos.index', compact('videos'));
    }
    
    public function createVideo()
    {
        return view('admin.videos.create');
    }
    
    public function storeVideo(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_path' => 'required|mimes:mp4,avi,mov|max:1048576', // 1GB = 1048576 KB
            'poli' => 'nullable|string|max:255',
            'duration' => 'nullable|integer',
            'order' => 'nullable|integer'
        ]);
        
        $data = $request->only(['title', 'description', 'poli', 'duration', 'order']);
        
        if ($request->hasFile('file_path')) {
            $data['file_path'] = $request->file('file_path')->store('videos', 'public');
        }
        
        Video::create($data);
        
        return redirect()->route('admin.videos.index')->with('success', 'Video berhasil ditambahkan');
    }
    
    public function editVideo(Video $video)
    {
        return view('admin.videos.edit', compact('video'));
    }
    
    public function updateVideo(Request $request, Video $video)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_path' => 'nullable|mimes:mp4,avi,mov|max:1048576', // 1GB = 1048576 KB
            'poli' => 'nullable|string|max:255',
            'duration' => 'nullable|integer',
            'order' => 'nullable|integer'
        ]);
        
        $data = $request->only(['title', 'description', 'poli', 'duration', 'order']);
        
        if ($request->hasFile('file_path')) {
            if ($video->file_path) {
                Storage::disk('public')->delete($video->file_path);
            }
            $data['file_path'] = $request->file('file_path')->store('videos', 'public');
        }
        
        $video->update($data);
        
        return redirect()->route('admin.videos.index')->with('success', 'Video berhasil diupdate');
    }
    
    public function showVideo(Video $video)
    {
        return view('admin.videos.show', compact('video'));
    }
    
    public function deleteVideo(Video $video)
    {
        if ($video->file_path) {
            Storage::disk('public')->delete($video->file_path);
        }
        
        $video->delete();
        
        return redirect()->route('admin.videos.index')->with('success', 'Video berhasil dihapus');
    }
    
    // Room Management
    public function rooms()
    {
        $rooms = \App\Models\Room::paginate(10);
        return view('admin.rooms.index', compact('rooms'));
    }
    
    public function createRoom()
    {
        return view('admin.rooms.create');
    }
    
    public function storeRoom(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:rooms',
            'description' => 'nullable|string',
            'floor' => 'nullable|string|max:50',
            'building' => 'nullable|string|max:100',
            'is_active' => 'boolean'
        ]);
        
        Room::create($request->all());
        
        return redirect()->route('admin.rooms.index')->with('success', 'Ruang berhasil ditambahkan');
    }
    
    public function editRoom(Room $room)
    {
        return view('admin.rooms.edit', compact('room'));
    }
    
    public function updateRoom(Request $request, Room $room)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:rooms,name,' . $room->id,
            'description' => 'nullable|string',
            'floor' => 'nullable|string|max:50',
            'building' => 'nullable|string|max:100',
            'is_active' => 'boolean'
        ]);
        
        $room->update($request->all());
        
        return redirect()->route('admin.rooms.index')->with('success', 'Ruang berhasil diupdate');
    }
    
    public function showRoom(Room $room)
    {
        $room->load('schedules.doctor');
        return view('admin.rooms.show', compact('room'));
    }
    
    public function deleteRoom(Room $room)
    {
        $room->delete();
        
        return redirect()->route('admin.rooms.index')->with('success', 'Ruang berhasil dihapus');
    }
}
