@extends('layouts.app')

@section('title', 'Tambah Video')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Tambah Video</h1>
            <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <h6>Terjadi kesalahan:</h6>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Form Tambah Video</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Title -->
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Video <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title') }}" 
                                       placeholder="Masukkan judul video" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="4" 
                                          placeholder="Masukkan deskripsi video (opsional)">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Poli -->
                            <div class="mb-3">
                                <label for="poli" class="form-label">Poli/Spesialisasi</label>
                                <select class="form-select @error('poli') is-invalid @enderror" id="poli" name="poli">
                                    <option value="">Pilih Poli (Opsional)</option>
                                    <option value="Umum" {{ old('poli') == 'Umum' ? 'selected' : '' }}>Umum</option>
                                    <option value="Anak" {{ old('poli') == 'Anak' ? 'selected' : '' }}>Anak</option>
                                    <option value="Kandungan" {{ old('poli') == 'Kandungan' ? 'selected' : '' }}>Kandungan</option>
                                    <option value="Bedah" {{ old('poli') == 'Bedah' ? 'selected' : '' }}>Bedah</option>
                                    <option value="Mata" {{ old('poli') == 'Mata' ? 'selected' : '' }}>Mata</option>
                                    <option value="THT" {{ old('poli') == 'THT' ? 'selected' : '' }}>THT</option>
                                    <option value="Kulit" {{ old('poli') == 'Kulit' ? 'selected' : '' }}>Kulit</option>
                                    <option value="Jantung" {{ old('poli') == 'Jantung' ? 'selected' : '' }}>Jantung</option>
                                    <option value="Paru" {{ old('poli') == 'Paru' ? 'selected' : '' }}>Paru</option>
                                    <option value="Saraf" {{ old('poli') == 'Saraf' ? 'selected' : '' }}>Saraf</option>
                                    <option value="Gigi" {{ old('poli') == 'Gigi' ? 'selected' : '' }}>Gigi</option>
                                    <option value="Psikiatri" {{ old('poli') == 'Psikiatri' ? 'selected' : '' }}>Psikiatri</option>
                                </select>
                                @error('poli')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Duration -->
                            <div class="mb-3">
                                <label for="duration" class="form-label">Durasi (menit)</label>
                                <input type="number" class="form-control @error('duration') is-invalid @enderror" 
                                       id="duration" name="duration" value="{{ old('duration') }}" 
                                       placeholder="Contoh: 15" min="1" max="999">
                                @error('duration')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Durasi video dalam menit (opsional)</div>
                            </div>
                            
                            <!-- Order -->
                            <div class="mb-3">
                                <label for="order" class="form-label">Urutan Tampil</label>
                                <input type="number" class="form-control @error('order') is-invalid @enderror" 
                                       id="order" name="order" value="{{ old('order', 1) }}" 
                                       placeholder="Contoh: 1" min="1" max="999">
                                @error('order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Urutan tampil video (semakin kecil semakin awal)</div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <!-- Video File -->
                            <div class="mb-3">
                                <label for="file_path" class="form-label">File Video <span class="text-danger">*</span></label>
                                <input type="file" class="form-control @error('file_path') is-invalid @enderror" 
                                       id="file_path" name="file_path" accept="video/*" required>
                                @error('file_path')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Format yang didukung: MP4, AVI, MOV, WMV<br>
                                    Maksimal ukuran: 1GB
                                </div>
                                
                                <!-- Progress Bar untuk Upload -->
                                <div id="upload-progress" class="mt-3" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="text-muted">Mengupload video...</small>
                                        <small id="upload-percentage" class="text-primary fw-bold">0%</small>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div id="upload-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated" 
                                             role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small id="upload-speed" class="text-muted"></small>
                                        <small id="upload-time" class="text-muted"></small>
                                    </div>
                                </div>
                                
                                <!-- File Info -->
                                <div id="file-info" class="mt-2" style="display: none;">
                                    <small class="text-info">
                                        <i class="fas fa-info-circle"></i> 
                                        <span id="file-name"></span> - 
                                        <span id="file-size"></span>
                                    </small>
                                </div>
                            </div>
                            
                            <!-- Thumbnail -->
                            <div class="mb-3">
                                <label for="thumbnail" class="form-label">Thumbnail</label>
                                <input type="file" class="form-control @error('thumbnail') is-invalid @enderror" 
                                       id="thumbnail" name="thumbnail" accept="image/*">
                                @error('thumbnail')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    Format: JPG, PNG, GIF<br>
                                    Maksimal: 5MB (opsional)
                                </div>
                            </div>
                            
                            <!-- Preview Area -->
                            <div class="mb-3">
                                <label class="form-label">Preview Thumbnail</label>
                                <div id="thumbnail-preview" class="border rounded p-3 text-center" style="min-height: 150px; display: none;">
                                    <img id="preview-image" src="" alt="Preview" class="img-fluid" style="max-height: 140px;">
                                </div>
                                <div id="no-preview" class="border rounded p-3 text-center text-muted" style="min-height: 150px; display: flex; align-items: center; justify-content: center;">
                                    <div>
                                        <i class="fas fa-image fa-2x mb-2"></i><br>
                                        <small>Preview thumbnail akan muncul di sini</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Status -->
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                           {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Video Aktif
                                    </label>
                                </div>
                                <div class="form-text">Video aktif akan ditampilkan di aplikasi</div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Video
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Tips Card -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="fas fa-lightbulb"></i> Tips Upload Video</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Format Video:</h6>
                        <ul class="small">
                            <li>Gunakan format MP4 untuk kompatibilitas terbaik</li>
                            <li>Resolusi yang disarankan: 720p atau 1080p</li>
                            <li>Pastikan audio jernih dan tidak ada noise</li>
                            <li>Ukuran file tidak terbatas - upload video sebesar apapun</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Thumbnail:</h6>
                        <ul class="small">
                            <li>Gunakan gambar yang menarik dan relevan</li>
                            <li>Rasio aspek 16:9 untuk hasil terbaik</li>
                            <li>Hindari gambar yang blur atau gelap</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Thumbnail preview
    document.getElementById('thumbnail').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const previewContainer = document.getElementById('thumbnail-preview');
        const noPreview = document.getElementById('no-preview');
        const previewImage = document.getElementById('preview-image');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewContainer.style.display = 'block';
                noPreview.style.display = 'none';
            };
            reader.readAsDataURL(file);
        } else {
            previewContainer.style.display = 'none';
            noPreview.style.display = 'flex';
        }
    });
    
    // File info display dan validasi ukuran video
    document.getElementById('file_path').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const fileInfo = document.getElementById('file-info');
        const fileName = document.getElementById('file-name');
        const fileSize = document.getElementById('file-size');
        
        if (file) {
            // Validasi ukuran file (1GB = 1024 * 1024 * 1024 bytes)
            const maxSize = 1024 * 1024 * 1024; // 1GB
            if (file.size > maxSize) {
                alert('Ukuran file video terlalu besar. Maksimal 1GB.');
                this.value = '';
                fileInfo.style.display = 'none';
                return;
            }
            
            // Show file info
            const fileSizeMB = (file.size / 1024 / 1024).toFixed(1);
            fileName.textContent = file.name;
            fileSize.textContent = fileSizeMB + ' MB';
            fileInfo.style.display = 'block';
        } else {
            fileInfo.style.display = 'none';
        }
    });
    
    // Thumbnail file size validation
    document.getElementById('thumbnail').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const maxSize = 5 * 1024 * 1024; // 5MB
            if (file.size > maxSize) {
                alert('Ukuran file thumbnail terlalu besar. Maksimal 5MB.');
                this.value = '';
                document.getElementById('thumbnail-preview').style.display = 'none';
                document.getElementById('no-preview').style.display = 'flex';
                return;
            }
        }
    });
    
    // Progress bar sederhana - hanya visual feedback
    document.querySelector('form').addEventListener('submit', function(e) {
        const videoFile = document.getElementById('file_path').files[0];
        
        if (videoFile) {
            // Tampilkan progress bar
            const progressContainer = document.getElementById('upload-progress');
            const progressBar = document.getElementById('upload-progress-bar');
            const progressPercentage = document.getElementById('upload-percentage');
            const uploadSpeed = document.getElementById('upload-speed');
            const uploadTime = document.getElementById('upload-time');
            const submitButton = document.querySelector('button[type="submit"]');
            
            // Tampilkan progress container
            progressContainer.style.display = 'block';
            
            // Disable submit button
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengupload...';
            
            // Set initial values
            progressPercentage.textContent = '0%';
            uploadSpeed.textContent = 'Memulai upload...';
            uploadTime.textContent = 'Menghitung...';
            
            // Animasi progress sederhana
            let progress = 0;
            const interval = setInterval(function() {
                progress += Math.random() * 5; // Random increment 0-5%
                
                if (progress >= 85) {
                    progress = 85; // Stop at 85% to show it's still processing
                    clearInterval(interval);
                    uploadSpeed.textContent = 'Memproses...';
                    uploadTime.textContent = 'Hampir selesai...';
                }
                
                progressBar.style.width = progress + '%';
                progressPercentage.textContent = Math.round(progress) + '%';
                
                // Simple speed simulation
                if (progress < 85) {
                    const speed = (Math.random() * 3 + 1).toFixed(1); // 1-4 MB/s
                    uploadSpeed.textContent = speed + ' MB/s';
                    
                    const remaining = Math.round((100 - progress) / 2); // Rough estimate
                    uploadTime.textContent = remaining + 's tersisa';
                }
            }, 1000); // Update every second
            
            // Let the form submit normally
            // The page will redirect when upload is complete
        }
    });
</script>
@endsection