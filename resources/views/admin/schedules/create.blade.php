@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Tambah Jadwal Baru</h1>
            <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Form Tambah Jadwal</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.schedules.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="doctor_id" class="form-label">Dokter <span class="text-danger">*</span></label>
                        <select class="form-select @error('doctor_id') is-invalid @enderror" id="doctor_id" name="doctor_id" required>
                            <option value="">Pilih Dokter</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                    {{ $doctor->name }} - {{ $doctor->specialization }}
                                </option>
                            @endforeach
                        </select>
                        @error('doctor_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="day" class="form-label">Hari <span class="text-danger">*</span></label>
                        <select class="form-select @error('day') is-invalid @enderror" id="day" name="day" required>
                            <option value="">Pilih Hari</option>
                            <option value="Senin" {{ old('day') == 'Senin' ? 'selected' : '' }}>Senin</option>
                            <option value="Selasa" {{ old('day') == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                            <option value="Rabu" {{ old('day') == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                            <option value="Kamis" {{ old('day') == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                            <option value="Jumat" {{ old('day') == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                            <option value="Sabtu" {{ old('day') == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                            <option value="Minggu" {{ old('day') == 'Minggu' ? 'selected' : '' }}>Minggu</option>
                        </select>
                        @error('day')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_time" class="form-label">Waktu Mulai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('start_time') is-invalid @enderror" id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_time" class="form-label">Waktu Selesai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('end_time') is-invalid @enderror" id="end_time" name="end_time" value="{{ old('end_time') }}" required>
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="room" class="form-label">Ruang</label>
                        <input type="text" class="form-control @error('room') is-invalid @enderror" id="room" name="room" value="{{ old('room') }}" placeholder="Masukkan nama ruang">
                        @error('room')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Masukkan catatan tambahan">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Jadwal Aktif
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Jadwal
                        </button>
                        <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Petunjuk</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li><i class="fas fa-info-circle text-info me-2"></i>Pilih dokter yang akan dijadwalkan</li>
                    <li><i class="fas fa-info-circle text-info me-2"></i>Tentukan hari dan waktu praktik</li>
                    <li><i class="fas fa-info-circle text-info me-2"></i>Pastikan waktu selesai lebih besar dari waktu mulai</li>
                    <li><i class="fas fa-info-circle text-info me-2"></i>Ruang dan catatan bersifat opsional</li>
                    <li><i class="fas fa-info-circle text-info me-2"></i>Centang 'Jadwal Aktif' untuk mengaktifkan jadwal</li>
                </ul>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Contoh Waktu</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border rounded p-2 mb-2">
                            <small class="text-muted">Pagi</small>
                            <div class="fw-bold">08:00 - 12:00</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2 mb-2">
                            <small class="text-muted">Siang</small>
                            <div class="fw-bold">13:00 - 17:00</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <small class="text-muted">Sore</small>
                            <div class="fw-bold">17:00 - 21:00</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <small class="text-muted">Malam</small>
                            <div class="fw-bold">19:00 - 22:00</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        @if($doctors->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Dokter Tersedia ({{ $doctors->count() }})</h5>
            </div>
            <div class="card-body">
                @foreach($doctors->take(3) as $doctor)
                    <div class="d-flex align-items-center mb-2">
                        @if($doctor->photo)
                            <img src="{{ asset('storage/' . $doctor->photo) }}" alt="{{ $doctor->name }}" class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                <i class="fas fa-user-md text-muted" style="font-size: 12px;"></i>
                            </div>
                        @endif
                        <div>
                            <div class="fw-bold" style="font-size: 14px;">{{ $doctor->name }}</div>
                            <small class="text-muted">{{ $doctor->specialization }}</small>
                        </div>
                    </div>
                @endforeach
                @if($doctors->count() > 3)
                    <small class="text-muted">dan {{ $doctors->count() - 3 }} dokter lainnya...</small>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Validate end time is after start time
    document.getElementById('end_time').addEventListener('change', function() {
        const startTime = document.getElementById('start_time').value;
        const endTime = this.value;
        
        if (startTime && endTime && endTime <= startTime) {
            alert('Waktu selesai harus lebih besar dari waktu mulai!');
            this.value = '';
        }
    });
    
    document.getElementById('start_time').addEventListener('change', function() {
        const startTime = this.value;
        const endTime = document.getElementById('end_time').value;
        
        if (startTime && endTime && endTime <= startTime) {
            alert('Waktu selesai harus lebih besar dari waktu mulai!');
            document.getElementById('end_time').value = '';
        }
    });
    
    // Auto-select doctor info when doctor is selected
    document.getElementById('doctor_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            // You can add additional functionality here if needed
            console.log('Selected doctor:', selectedOption.text);
        }
    });
</script>
@endpush