<?php echo app('Illuminate\Foundation\Vite')(['resources/css/home.css']); ?>
<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>
    <div class="row align-items-center" style="min-height: 85vh; ">
        <div class="col-md-5">
            <div class="text-banner">
                <h1 class="fw-bold" style="font-size: 3rem; color: rgb(65, 88, 194);"><?php echo e($textBanner['title']); ?></h1>
                <h4 class="fw-bold"><?php echo e($textBanner['subtitle']); ?></h4>
                <p class="my-3 text-muted" style="text-align: justify; width: 80%;"><?php echo e($textBanner['description']); ?></p>
            </div>
        </div>

        <div class="col-md-7 position-relative">
            <div id="slide-bg-1" class="banner-bg" style="background-image: url('<?php echo e($banners[0]['image']); ?>'); opacity: 0.65;"></div>
            <div id="slide-bg-2" class="banner-bg" style="background-image: url('<?php echo e($banners[1]['image']); ?>'); opacity: 0;"></div>
            
            <div class="slide-indicator">
                <span id="slide-title" class="fw-bold text-muted"><?php echo e($banners[0]['title']); ?></span>
                <div class="d-flex gap-2 mt-2">
                    <div class="indicator-line"><div class="indicator-progress" id="progress-0"></div></div>
                    <div class="indicator-line"><div class="indicator-progress" id="progress-1"></div></div>
                    <div class="indicator-line"><div class="indicator-progress" id="progress-2"></div></div>
                </div>
            </div>

            <div class="poster-container">
                <?php
                    $fallbackPosters = [
                        asset('images/Lycoris Recoil.jpg'),
                        asset('images/Make Heroine ga Oosugiru!.jpg'),
                        asset('images/High School Fleet Movie.jpg'),
                        asset('images/Hachigatsu no Cinderella Nine PV.jpg'),
                    ];
                    $heroWorks = $works->filter(fn ($item) => !empty($item->nama_file_gambar))->take(4)->values();
                ?>
                <?php for($i = 0; $i < 4; $i++): ?>
                    <?php
                        $heroItem = $heroWorks->get($i);
                        $heroPosterUrl = $heroItem
                            ? (str_starts_with($heroItem->nama_file_gambar, 'http')
                                ? $heroItem->nama_file_gambar
                                : asset('images/' . basename($heroItem->nama_file_gambar)))
                            : $fallbackPosters[$i];
                        $heroPosterAlt = $heroItem ? $heroItem->judul_anime : 'Poster ' . ($i + 1);
                    ?>
                    <img src="<?php echo e($heroPosterUrl); ?>" class="poster poster-<?php echo e($i + 1); ?> shadow-lg rounded-3" alt="<?php echo e($heroPosterAlt); ?>">
                <?php endfor; ?>
            </div>
        </div>
    </div>

    <div class="my-5" style="padding-top: 5rem;">
        <div class="text-center">
            <h4 class="text-muted fw-bold">LIST WORKS</h4>
        </div>
        <div class="d-flex flex-nowrap overflow-x-auto" style="padding-top: 2rem;">
            <?php $__currentLoopData = $works; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $work): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $workPoster = $work->nama_file_gambar
                        ? (str_starts_with($work->nama_file_gambar, 'http')
                            ? $work->nama_file_gambar
                            : asset('images/' . basename($work->nama_file_gambar)))
                        : '';
                ?>
                <div class="col-4 col-md-2 mx-2 card-container">
                    <div class="card h-100 box-shadow">
                        <img src="<?php echo e($workPoster); ?>" class="card-img-top" alt="<?php echo e($work->judul_anime); ?> Poster" style="object-fit: cover; height: 100%;">
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <div class="py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <h4 class="fw-bold mb-4 border-start border-4 border-primary ps-3 text-uppercase">NEW RELEASE</h4>

                <?php if($newRelease): ?>
                    <?php
                        $newReleasePoster = $newRelease->nama_file_gambar
                            ? (str_starts_with($newRelease->nama_file_gambar, 'http')
                                ? $newRelease->nama_file_gambar
                                : asset('images/' . basename($newRelease->nama_file_gambar)))
                            : asset('images/msl4.png');
                        $releaseDate = \Carbon\Carbon::parse($newRelease->tahun_rilis);
                    ?>
                    <div class="card border-0 shadow-sm p-3 p-md-4 rounded-4 fade-in-up">
                        <div class="row g-4 align-items-center">
                            <div class="col-12 col-md-4 col-lg-3">
                                <img src="<?php echo e($newReleasePoster); ?>" alt="<?php echo e($newRelease->judul_anime); ?>" class="img-fluid rounded-3 shadow-sm w-100 object-fit-cover" style="max-height: 380px;">
                            </div>

                            <div class="col-12 col-md-8 col-lg-9 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                        <span class="badge bg-primary px-3 py-2 rounded-pill"><?php echo e($newRelease->tipe); ?></span>
                                        <span class="badge bg-dark px-3 py-2 rounded-pill"><?php echo e($newRelease->musim_rilis); ?> <?php echo e($releaseDate->format('Y')); ?></span>
                                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><?php echo e($newRelease->jumlah_episode); ?> Episodes</span>
                                    </div>

                                    <h4 class="fw-bold text-dark mb-1">
                                        <a href="<?php echo e(route('project.detail', $newRelease->id)); ?>" class="text-decoration-none text-dark"><?php echo e($newRelease->judul_anime); ?></a>
                                    </h4>
                                    <p class="text-muted small mb-3"><?php echo e($newRelease->genre_utama); ?> &bull; Release Date: <?php echo e($releaseDate->format('d M Y')); ?></p>
                                    <hr class="my-3 text-secondary opacity-25">

                                    <div class="row g-2 text-secondary small">
                                        <div class="col-sm-6">
                                            <span class="fw-semibold text-dark">Director:</span> <?php echo e($newRelease->sutradara); ?>

                                        </div>
                                        <div class="col-sm-6">
                                            <span class="fw-semibold text-dark">Adaptation Source:</span> <?php echo e($newRelease->sumber_adaptasi); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card border-0 shadow-sm p-4 rounded-4 text-center text-muted">
                        No anime release data available yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="d-flex align-items-center mb-4">
                    <h2 class="fw-bold text-primary mb-0">EVENT</h2>
                </div>
                <div class="list-group list-group-flush border-top border-bottom">
                    <?php $__empty_1 = true; $__currentLoopData = $newsList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e($item->link); ?>" target="_blank" rel="noopener noreferrer" class="list-group-item list-group-item-action py-3 px-0 d-flex justify-content-between align-items-center border-bottom text-decoration-none">
                            <div>
                                <h6 class="fw-bold text-dark mb-1"><?php echo e($item->nama); ?></h6>
                                <small class="text-muted"><?php echo e($item->tanggal_event->format('Y.m.d')); ?></small>
                            </div>
                            <i class="bi bi-play-fill text-primary fs-5 ms-3"></i>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="py-3 text-center text-muted">No news available.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = <?php echo json_encode($banners, 15, 512) ?>;
        
        let currentIndex = 0;
        let activeBg = 1;
        
        const bg1 = document.getElementById('slide-bg-1');
        const bg2 = document.getElementById('slide-bg-2');
        const titleElement = document.getElementById('slide-title');
        
        const progresses = [
            document.getElementById('progress-0'),
            document.getElementById('progress-1'),
            document.getElementById('progress-2')
        ];

        function startProgress() {
            progresses.forEach(p => {
                p.style.transition = 'none';
                p.style.width = '0%';
            });
            
            setTimeout(() => {
                progresses[currentIndex].style.transition = 'width 4.9s linear';
                progresses[currentIndex].style.width = '100%';
            }, 50);
        }

        function nextSlide() {
            titleElement.style.opacity = 0;
            currentIndex = (currentIndex + 1) % slides.length;
            
            const nextBg = activeBg === 1 ? bg2 : bg1;
            const currentBg = activeBg === 1 ? bg1 : bg2;
            
            nextBg.style.backgroundImage = `url('${slides[currentIndex].image}')`;
            nextBg.style.opacity = 0.65;
            currentBg.style.opacity = 0;
            
            activeBg = activeBg === 1 ? 2 : 1;

            setTimeout(() => {
                titleElement.textContent = slides[currentIndex].title;
                titleElement.style.opacity = 1;
            }, 500);

            startProgress();
        }

        startProgress();
        setInterval(nextSlide, 5000);
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documents\Pendidikan\Kuliah\SEMESTER III\Rekayasa Web\soal\resources\views/page/home.blade.php ENDPATH**/ ?>