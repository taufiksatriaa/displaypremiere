@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Import Data Excel</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Download Template Section -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="fas fa-download"></i> Download Template</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">Download template Excel untuk memudahkan input data dokter, jadwal, dan video.</p>
                                    <a href="{{ route('excel.template') }}" class="btn btn-primary">
                                        <i class="fas fa-file-excel"></i> Download Template Excel
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card border-info">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Panduan</h5>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled mb-0">
                                        <li><i class="fas fa-check text-success"></i> Download template terlebih dahulu</li>
                                        <li><i class="fas fa-check text-success"></i> Isi data sesuai format yang ada</li>
                                        <li><i class="fas fa-check text-success"></i> Simpan file dalam format .xlsx</li>
                                        <li><i class="fas fa-check text-success"></i> Upload file yang sudah diisi</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Section -->
                    <div class="card border-success">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-upload"></i> Upload File Excel</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('excel.import') }}" method="POST" enctype="multipart/form-data" id="importForm">
                                @csrf
                                <div class="mb-3">
                                    <label for="excel_file" class="form-label">Pilih File Excel</label>
                                    <input type="file" class="form-control @error('excel_file') is-invalid @enderror" 
                                           id="excel_file" name="excel_file" accept=".xlsx,.xls" required>
                                    @error('excel_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">
                                        Format yang didukung: .xlsx, .xls (Maksimal 10MB)
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="confirm_backup" required>
                                        <label class="form-check-label" for="confirm_backup">
                                            Saya sudah melakukan backup data sebelum import
                                        </label>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="button" class="btn btn-secondary me-md-2" onclick="window.history.back()">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="submit" class="btn btn-success" id="submitBtn">
                                        <i class="fas fa-upload"></i> Import Data
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Progress Section -->
                    <div id="progressSection" class="mt-4" style="display: none;">
                        <div class="card border-warning">
                            <div class="card-body">
                                <h6><i class="fas fa-spinner fa-spin"></i> Sedang memproses import...</h6>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                         role="progressbar" style="width: 100%"></div>
                                </div>
                                <small class="text-muted">Mohon tunggu, proses import sedang berlangsung...</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('importForm').addEventListener('submit', function() {
    document.getElementById('submitBtn').disabled = true;
    document.getElementById('progressSection').style.display = 'block';
    document.getElementById('submitBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
});

// File validation
document.getElementById('excel_file').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const fileSize = file.size / 1024 / 1024; // Convert to MB
        const allowedTypes = ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 
                             'application/vnd.ms-excel'];
        
        if (fileSize > 10) {
            alert('Ukuran file terlalu besar. Maksimal 10MB.');
            this.value = '';
            return;
        }
        
        if (!allowedTypes.includes(file.type)) {
            alert('Format file tidak didukung. Gunakan .xlsx atau .xls');
            this.value = '';
            return;
        }
    }
});
</script>
@endsection