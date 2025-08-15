@extends('layouts.app')

@section('title', 'Tambah Dokter')

@section('styles')
<style>
    @media (max-width: 768px) {
        .col-md-8 {
            padding-left: 0;
            padding-right: 0;
        }
        
        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .form-control,
        .form-select {
            font-size: 1rem;
            padding: 0.75rem;
        }
        
        .d-grid.gap-2.d-md-flex {
            gap: 0.5rem !important;
        }
        
        .d-grid.gap-2.d-md-flex .btn {
            padding: 0.75rem 1rem;
        }
    }
    
    @media (max-width: 576px) {
        .card {
            border: none;
            box-shadow: none;
        }
        
        .card-body {
            padding: 1rem;
        }
        
        .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }
        
        .justify-content-md-end {
            justify-content: stretch !important;
        }
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Tambah Dokter</h1>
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
                <form action="{{ route('admin.doctors.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Dokter <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="specialization" class="form-label">Spesialisasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('specialization') is-invalid @enderror" id="specialization" name="specialization" value="{{ old('specialization') }}" required>
                        @error('specialization')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="poli" class="form-label">Poli <span class="text-danger">*</span></label>
                        <select class="form-select @error('poli') is-invalid @enderror" id="poli" name="poli" required>
                            <option value="">Pilih Poli</option>
                            <option value="umum" {{ old('poli') == 'umum' ? 'selected' : '' }}>Umum</option>
                            <option value="anak" {{ old('poli') == 'anak' ? 'selected' : '' }}>Anak</option>
                            <option value="kandungan" {{ old('poli') == 'kandungan' ? 'selected' : '' }}>Kandungan</option>
                            <option value="jantung" {{ old('poli') == 'jantung' ? 'selected' : '' }}>Jantung</option>
                            <option value="mata" {{ old('poli') == 'mata' ? 'selected' : '' }}>Mata</option>
                            <option value="tht" {{ old('poli') == 'tht' ? 'selected' : '' }}>THT</option>
                            <option value="kulit" {{ old('poli') == 'kulit' ? 'selected' : '' }}>Kulit</option>
                            <option value="gigi" {{ old('poli') == 'gigi' ? 'selected' : '' }}>Gigi</option>
                        </select>
                        @error('poli')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="photo" class="form-label">Foto Dokter</label>
                        <input type="file" class="form-control @error('photo') is-invalid @enderror" id="photo" name="photo" accept="image/*">
                        <div class="form-text">Format yang didukung: JPG, PNG, GIF. Maksimal 2MB.</div>
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Aktif
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection