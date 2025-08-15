@extends('layouts.app')

@section('title', 'Edit Dokter')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Edit Dokter</h1>
            <a href="{{ route('admin.doctors.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.doctors.update', $doctor) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Dokter <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $doctor->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="specialization" class="form-label">Spesialisasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('specialization') is-invalid @enderror" id="specialization" name="specialization" value="{{ old('specialization', $doctor->specialization) }}" required>
                        @error('specialization')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="poli" class="form-label">Poli *</label>
                        <select class="form-control" id="poli" name="poli" required>
                            <option value="">Pilih Poli</option>
                            <option value="umum" {{ old('poli', $doctor->poli) == 'umum' ? 'selected' : '' }}>Poli Umum</option>
                            <option value="anak" {{ old('poli', $doctor->poli) == 'anak' ? 'selected' : '' }}>Poli Anak</option>
                            <option value="kandungan" {{ old('poli', $doctor->poli) == 'kandungan' ? 'selected' : '' }}>Poli Kandungan</option>
                            <option value="jantung" {{ old('poli', $doctor->poli) == 'jantung' ? 'selected' : '' }}>Poli Jantung</option>
                            <option value="mata" {{ old('poli', $doctor->poli) == 'mata' ? 'selected' : '' }}>Poli Mata</option>
                            <option value="gigi" {{ old('poli', $doctor->poli) == 'gigi' ? 'selected' : '' }}>Poli Gigi</option>
                            <option value="tht" {{ old('poli', $doctor->poli) == 'tht' ? 'selected' : '' }}>Poli THT</option>
                            <option value="kulit" {{ old('poli', $doctor->poli) == 'kulit' ? 'selected' : '' }}>Poli Kulit</option>
                            <option value="saraf" {{ old('poli', $doctor->poli) == 'saraf' ? 'selected' : '' }}>Poli Saraf</option>
                            <option value="bedah" {{ old('poli', $doctor->poli) == 'bedah' ? 'selected' : '' }}>Poli Bedah</option>
                            <option value="internal medicine clinic" {{ old('poli', $doctor->poli) == 'internal medicine clinic' ? 'selected' : '' }}>Internal Medicine Clinic</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="photo" class="form-label">Foto Dokter</label>
                        @if($doctor->photo)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $doctor->photo) }}" alt="{{ $doctor->name }}" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                <div class="form-text">Foto saat ini</div>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('photo') is-invalid @enderror" id="photo" name="photo" accept="image/*">
                        <div class="form-text">Format yang didukung: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</div>
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $doctor->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Aktif
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection