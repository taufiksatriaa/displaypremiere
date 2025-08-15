<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Jadwal Dokter & Video Promosi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #789461 0%, #5a6e47 100%);
            color: white;
            overflow: hidden;
        }

        .container {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: rgba(0, 0, 0, 0.3);
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(10px);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-img {
            height: 60px;
            width: auto;
            filter: drop-shadow(2px 2px 4px rgba(0, 0, 0, 0.5));
        }

        .logo h1 {
            font-size: 2.5rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .datetime {
            text-align: right;
            font-size: 1.2rem;
        }

        .main-content {
            flex: 1;
            display: flex;
            padding: 20px;
            gap: 20px;
        }

        .video-section {
            flex: 1;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .video-container {
            width: 100%;
            height: 100%;
            position: relative;
        }

        video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .schedule-section {
            flex: 1;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 30px;
            backdrop-filter: blur(10px);
            overflow-y: auto;
        }

        .poli-selector {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 8px;
            margin-bottom: 30px;
            max-height: 120px;
            overflow-y: auto;
        }

        .poli-btn {
            padding: 8px 12px;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            border-radius: 20px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: bold;
            font-size: 0.85rem;
            white-space: nowrap;
            text-overflow: ellipsis;
            overflow: hidden;
        }

        .poli-btn.active,
        .poli-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .schedule-title {
            font-size: 2rem;
            margin-bottom: 20px;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .schedule-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .schedule-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 25px;
            border-radius: 15px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .schedule-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
            border-color: #4CAF50;
        }

        .doctor-photo-container {
            margin-bottom: 15px;
        }

        .doctor-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .doctor-photo-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.1));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: rgba(255, 255, 255, 0.6);
            border: 4px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .doctor-info {
            width: 100%;
        }

        .doctor-name {
            font-size: 1.4rem;
            font-weight: bold;
            margin-bottom: 8px;
            color: #ffffff;
        }

        .doctor-specialty {
            color: #E8F5E8;
            margin-bottom: 15px;
            font-size: 1rem;
        }

        .schedule-time {
            font-size: 1.2rem;
            color: #FFE082;
            font-weight: bold;
            margin-bottom: 10px;
            padding: 8px 15px;
            background: rgba(255, 224, 130, 0.1);
            border-radius: 20px;
            display: inline-block;
        }

        .room-info {
            color: #B3E5FC;
            margin-top: 5px;
            font-size: 0.95rem;
        }

        .no-schedule {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.2rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            border: 2px dashed rgba(255, 255, 255, 0.2);
        }

        /* Responsive adjustments - Enhanced */
        @media (max-width: 1200px) {
            .main-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .video-section,
            .schedule-section {
                flex: none;
                height: 50vh;
            }
            
            .schedule-container {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            header {
                padding: 15px;
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            
            .logo h1 {
                font-size: 1.8rem;
            }
            
            .datetime {
                font-size: 1rem;
                text-align: center;
            }
            
            .main-content {
                padding: 10px;
                gap: 10px;
            }
            
            .schedule-section {
                padding: 20px;
            }
            
            .schedule-title {
                font-size: 1.5rem;
                margin-bottom: 15px;
            }
            
            .poli-selector {
                grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
                gap: 6px;
                margin-bottom: 20px;
            }
            
            .poli-btn {
                padding: 6px 10px;
                font-size: 0.75rem;
            }
            
            .schedule-container {
                grid-template-columns: 1fr;
                padding: 10px;
                gap: 15px;
            }
            
            .schedule-item {
                padding: 20px;
            }
            
            .doctor-photo,
            .doctor-photo-placeholder {
                width: 100px;
                height: 100px;
            }
            
            .doctor-photo-placeholder {
                font-size: 2.5rem;
            }
            
            .doctor-name {
                font-size: 1.2rem;
            }
            
            .doctor-specialty {
                font-size: 0.9rem;
            }
            
            .schedule-time {
                font-size: 1rem;
                padding: 6px 12px;
            }
            
            .room-info {
                font-size: 0.85rem;
            }
            
            .running-text {
                padding: 10px;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 480px) {
            .logo h1 {
                font-size: 1.5rem;
            }
            
            .datetime {
                font-size: 0.9rem;
            }
            
            .main-content {
                padding: 8px;
            }
            
            .schedule-section {
                padding: 15px;
            }
            
            .schedule-title {
                font-size: 1.3rem;
            }
            
            .poli-selector {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            }
            
            .poli-btn {
                padding: 5px 8px;
                font-size: 0.7rem;
            }
            
            .schedule-item {
                padding: 15px;
            }
            
            .doctor-photo,
            .doctor-photo-placeholder {
                width: 80px;
                height: 80px;
            }
            
            .doctor-photo-placeholder {
                font-size: 2rem;
            }
            
            .doctor-name {
                font-size: 1.1rem;
            }
            
            .doctor-specialty {
                font-size: 0.85rem;
            }
            
            .schedule-time {
                font-size: 0.9rem;
                padding: 5px 10px;
            }
            
            .room-info {
                font-size: 0.8rem;
            }
        }
        
        /* Landscape orientation for tablets */
        @media (max-width: 1024px) and (orientation: landscape) {
            .main-content {
                flex-direction: row;
            }
            
            .video-section {
                flex: 1.2;
            }
            
            .schedule-section {
                flex: 0.8;
                height: auto;
            }
            
            .schedule-container {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
        }

        .running-text {
            background: rgba(0, 0, 0, 0.5);
            padding: 15px;
            color: #FFE082;
            font-size: 1.1rem;
            backdrop-filter: blur(10px);
        }

        .no-schedule {
            text-align: center;
            padding: 40px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.2rem;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .schedule-item {
            animation: fadeIn 0.5s ease-in-out;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo-center">
                <img src="{{ asset('public/images/logo.png') }}" alt="Logo RS" class="logo-img">
                <h1>RS MITRA MEDIKA PREMIERE</h1>
            </div>
            <div class="datetime" id="datetime"></div>
        </header>
        
        <div class="main-content">
            <!-- Video Section -->
            <div class="video-section">
                <div class="video-container" id="videoContainer">
                    @if($videos->count() > 0)
                        <video id="promoVideo" autoplay loop controls>
                            <source src="{{ asset('storage/' . $videos->first()->file_path) }}" type="video/mp4">
                            Video tidak dapat diputar
                        </video>
                    @else
                        <div style="display: flex; align-items: center; justify-content: center; height: 100%; font-size: 1.5rem; color: rgba(255,255,255,0.7);">
                            📺 Tidak ada video promosi
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Schedule Section -->
            <div class="schedule-section">
                <h2 class="schedule-title">📅 Jadwal Dokter Hari Ini</h2>
                
                <div class="poli-selector">
                    <button class="poli-btn {{ $poli == 'semua' ? 'active' : '' }}" onclick="changePoli('semua')">🏥 Semua Poli</button>
                    <button class="poli-btn {{ $poli == 'umum' ? 'active' : '' }}" onclick="changePoli('umum')">🩺 Poli Umum</button>
                    <button class="poli-btn {{ $poli == 'anak' ? 'active' : '' }}" onclick="changePoli('anak')">👶 Poli Anak</button>
                    <button class="poli-btn {{ $poli == 'kandungan' ? 'active' : '' }}" onclick="changePoli('kandungan')">🤱 Poli Kandungan</button>
                    <button class="poli-btn {{ $poli == 'jantung' ? 'active' : '' }}" onclick="changePoli('jantung')">❤️ Poli Jantung</button>
                    <button class="poli-btn {{ $poli == 'mata' ? 'active' : '' }}" onclick="changePoli('mata')">👁️ Poli Mata</button>
                    <button class="poli-btn {{ $poli == 'gigi' ? 'active' : '' }}" onclick="changePoli('gigi')">🦷 Poli Gigi</button>
                    <button class="poli-btn {{ $poli == 'tht' ? 'active' : '' }}" onclick="changePoli('tht')">👂 Poli THT</button>
                    <button class="poli-btn {{ $poli == 'kulit' ? 'active' : '' }}" onclick="changePoli('kulit')">🧴 Poli Kulit</button>
                    <button class="poli-btn {{ $poli == 'saraf' ? 'active' : '' }}" onclick="changePoli('saraf')">🧠 Poli Saraf</button>
                    <button class="poli-btn {{ $poli == 'bedah' ? 'active' : '' }}" onclick="changePoli('bedah')">🔪 Poli Bedah</button>
                    <button class="poli-btn {{ $poli == 'internal medicine clinic' ? 'active' : '' }}" onclick="changePoli('internal medicine clinic')">🏥 Internal Medicine</button>
                </div>
                
                <div class="schedule-container" id="scheduleContainer">
                    @if($schedules->count() > 0)
                        @foreach($schedules as $schedule)
                            <div class="schedule-item">
                                <div class="doctor-photo-container">
                                    @if($schedule->doctor->photo)
                                        <img src="{{ asset('storage/' . $schedule->doctor->photo) }}" alt="{{ $schedule->doctor->name }}" class="doctor-photo">
                                    @else
                                        <div class="doctor-photo-placeholder">
                                            👨‍⚕️
                                        </div>
                                    @endif
                                </div>
                                <div class="doctor-info">
                                    <div class="doctor-name">{{ $schedule->doctor->name }}</div>
                                    <div class="doctor-specialty">{{ $schedule->doctor->specialization }}</div>
                                    <div class="schedule-time">🕐 {{ date('H:i', strtotime($schedule->start_time)) }} - {{ date('H:i', strtotime($schedule->end_time)) }}</div>
                                    @if($schedule->room)
                                        <div class="room-info">🏠 Ruang: {{ $schedule->room }}</div>
                                    @endif
                                    @if($schedule->notes)
                                        <div class="room-info">📝 {{ $schedule->notes }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="no-schedule">
                            <div>😴 Tidak ada jadwal dokter hari ini</div>
                            <div style="font-size: 0.9rem; margin-top: 10px;">untuk {{ $poli == 'semua' ? 'Semua Poli' : ucfirst($poli) }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <footer>
            <div class="running-text">
                <marquee>🌟 Selamat datang di RS MITRA MEDIKA PREMIERE kami. Untuk informasi lebih lanjut hubungi (021) 123-4567 | Jam Operasional: 24 Jam | Gawat Darurat: (021) 999-8888 🌟</marquee>
            </div>
        </footer>
    </div>
    
    <script>
        // Update datetime
        function updateDateTime() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            document.getElementById('datetime').textContent = now.toLocaleDateString('id-ID', options);
        }
        
        // Change poli
        function changePoli(poli) {
            window.location.href = `/?poli=${poli}`;
        }
        
        // Auto refresh data every 30 seconds
        function refreshData() {
            const currentPoli = new URLSearchParams(window.location.search).get('poli') || 'semua';
            fetch(`/api/display?poli=${currentPoli}`)
                .then(response => response.json())
                .then(data => {
                    // Update schedules
                    updateSchedules(data.schedules);
                    // Update videos if needed
                    updateVideos(data.videos);
                })
                .catch(error => console.log('Error refreshing data:', error));
        }
        
        function updateSchedules(schedules) {
            const container = document.getElementById('scheduleContainer');
            if (schedules.length === 0) {
                const currentPoli = new URLSearchParams(window.location.search).get('poli') || 'semua';
                const poliName = currentPoli === 'semua' ? 'Semua Poli' : currentPoli.charAt(0).toUpperCase() + currentPoli.slice(1);
                container.innerHTML = `
                    <div class="no-schedule">
                        <div>😴 Tidak ada jadwal dokter hari ini</div>
                        <div style="font-size: 0.9rem; margin-top: 10px;">untuk ${poliName}</div>
                    </div>
                `;
                return;
            }
            
            let html = '';
            schedules.forEach(schedule => {
                const doctorPhoto = schedule.doctor.photo 
                    ? `<img src="/storage/${schedule.doctor.photo}" alt="${schedule.doctor.name}" class="doctor-photo">` 
                    : `<div class="doctor-photo-placeholder">👨‍⚕️</div>`;
                    
                html += `
                    <div class="schedule-item">
                        <div class="doctor-photo-container">
                            ${doctorPhoto}
                        </div>
                        <div class="doctor-info">
                            <div class="doctor-name">${schedule.doctor.name}</div>
                            <div class="doctor-specialty">${schedule.doctor.specialization}</div>
                            <div class="schedule-time">🕐 ${schedule.start_time} - ${schedule.end_time}</div>
                            ${schedule.room ? `<div class="room-info">🏠 Ruang: ${schedule.room}</div>` : ''}
                            ${schedule.notes ? `<div class="room-info">📝 ${schedule.notes}</div>` : ''}
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        }
        
        function updateVideos(videos) {
            // Video rotation logic can be implemented here
            if (videos.length > 1) {
                // Implement video rotation
            }
        }
        
        // Handle orientation change and resize
        function handleResize() {
            const container = document.querySelector('.main-content');
            const videoSection = document.querySelector('.video-section');
            const scheduleSection = document.querySelector('.schedule-section');
            
            if (window.innerWidth <= 768) {
                container.style.flexDirection = 'column';
                videoSection.style.height = '40vh';
                scheduleSection.style.height = 'auto';
            } else if (window.innerWidth <= 1200) {
                container.style.flexDirection = 'column';
                videoSection.style.height = '50vh';
                scheduleSection.style.height = '50vh';
            } else {
                container.style.flexDirection = 'row';
                videoSection.style.height = 'auto';
                scheduleSection.style.height = 'auto';
            }
        }
        
        // Add event listeners
        window.addEventListener('resize', handleResize);
        window.addEventListener('orientationchange', function() {
            setTimeout(handleResize, 100);
        });
        
        // Initialize on load
        handleResize();
        setInterval(updateDateTime, 1000);
        setInterval(refreshData, 30000); // Refresh every 30 seconds
        
        // Touch gestures for mobile
        let touchStartX = 0;
        let touchEndX = 0;
        
        function handleGesture() {
            if (touchEndX < touchStartX - 50) {
                // Swipe left - next poli
                const currentPoli = new URLSearchParams(window.location.search).get('poli') || 'semua';
                const poliList = ['semua', 'umum', 'anak', 'kandungan', 'jantung', 'mata', 'gigi', 'tht', 'kulit', 'saraf', 'bedah'];
                const currentIndex = poliList.indexOf(currentPoli);
                const nextIndex = (currentIndex + 1) % poliList.length;
                changePoli(poliList[nextIndex]);
            }
            
            if (touchEndX > touchStartX + 50) {
                // Swipe right - previous poli
                const currentPoli = new URLSearchParams(window.location.search).get('poli') || 'semua';
                const poliList = ['semua', 'umum', 'anak', 'kandungan', 'jantung', 'mata', 'gigi', 'tht', 'kulit', 'saraf', 'bedah'];
                const currentIndex = poliList.indexOf(currentPoli);
                const prevIndex = currentIndex === 0 ? poliList.length - 1 : currentIndex - 1;
                changePoli(poliList[prevIndex]);
            }
        }
        
        document.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
        });
        
        document.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            handleGesture();
        });
    </script>
</body>
</html>
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    overflow: hidden;
    background: rgba(120, 148, 97, 0.1); /* Transparansi warna #789461 */
    border: 2px solid #789461;
    /* Atau gunakan gradient dengan warna #789461 */
    background: linear-gradient(135deg, #789461 0%, #5a6e47 100%);
    color: white;
    overflow: hidden;
    .logo-center {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }
    
    <!-- Gunakan path absolut untuk testing -->
    <img src="{{ asset('public/images/logo.png') }}" alt="Logo RS" class="logo-img">
    
    <!-- Atau coba dengan URL lengkap -->
    <img src="http://localhost/display/public/images/logo.png" alt="Logo RS" class="logo-img">
}