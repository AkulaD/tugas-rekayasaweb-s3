<?php $__env->startSection('title', 'Admin Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard Overview'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Welcome, <?php echo e(session('admin_name')); ?></h4>
        <p class="text-muted small mb-0">Summary of anime catalog statistics and the A-1 Pictures management panel.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?php echo e(route('admin.projects.index')); ?>" class="btn btn-a1 btn-sm px-3 py-2 d-inline-flex align-items-center gap-2">
            <i class="bi bi-collection-play"></i>
            <span>Manage Projects</span>
        </a>
        <a href="<?php echo e(route('admin.events.index')); ?>" class="btn btn-outline-primary btn-sm px-3 py-2 d-inline-flex align-items-center gap-2">
            <i class="bi bi-calendar-event"></i>
            <span>Manage Events</span>
        </a>
        <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-outline-secondary btn-sm px-3 py-2 d-inline-flex align-items-center gap-2">
            <i class="bi bi-people"></i>
            <span>Manage Users</span>
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3 p-lg-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase mb-1">Total Projects</div>
                    <h3 class="fw-bold mb-0 text-dark"><?php echo e($totalProjects); ?></h3>
                    <span class="text-muted" style="font-size: 0.75rem;">Works in catalog</span>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background-color: #eef3fb; color: #1e4fa3;">
                    <i class="bi bi-collection-play fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3 p-lg-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase mb-1">Events & News</div>
                    <h3 class="fw-bold mb-0 text-dark"><?php echo e($totalEvents); ?></h3>
                    <span class="text-muted" style="font-size: 0.75rem;"><?php echo e($eventCount); ?> Events, <?php echo e($newsCount); ?> News</span>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background-color: #eef3fb; color: #1e4fa3;">
                    <i class="bi bi-calendar-event fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3 p-lg-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase mb-1">Total Users</div>
                    <h3 class="fw-bold mb-0 text-dark"><?php echo e($totalUsers); ?></h3>
                    <span class="text-muted" style="font-size: 0.75rem;">Admin accounts</span>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background-color: #eef3fb; color: #1e4fa3;">
                    <i class="bi bi-people fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3 p-lg-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase mb-1">Auth Status</div>
                    <h5 class="fw-bold mb-1 text-success">Active Session</h5>
                    <span class="text-muted" style="font-size: 0.75rem;">Middleware protected</span>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center bg-success-subtle text-success flex-shrink-0" style="width: 48px; height: 48px;">
                    <i class="bi bi-shield-check fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h6 class="mb-0 fw-bold text-dark">Release Statistics per Year</h6>
                    <small class="text-muted">
                        <?php if($peakStat): ?>
                            Peak production in <strong class="text-dark"><?php echo e($peakStat->release_year); ?></strong> (<?php echo e($peakStat->total); ?> anime)
                        <?php else: ?>
                            Distribution of anime count by release year
                        <?php endif; ?>
                    </small>
                </div>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-primary active" id="btnBarChart">Bar</button>
                    <button type="button" class="btn btn-outline-primary" id="btnLineChart">Line</button>
                </div>
            </div>
            <div class="card-body p-3 p-lg-4 d-flex align-items-center">
                <?php if($chartYears->isNotEmpty()): ?>
                    <div style="position: relative; width: 100%; height: 320px;">
                        <canvas id="yearlyProjectChart"></canvas>
                    </div>
                <?php else: ?>
                    <div class="text-center text-muted w-100 py-5">
                        <i class="bi bi-bar-chart fs-3 d-block mb-2"></i>
                        No release year data available to display.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="mb-0 fw-bold text-dark">Recent Projects</h6>
                    <small class="text-muted">Latest 6 catalog entries</small>
                </div>
                <a href="<?php echo e(route('admin.projects.index')); ?>" class="btn btn-light btn-sm text-primary fw-semibold">
                    View All <i class="bi bi-chevron-right ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Anime Title</th>
                            <th class="text-center text-nowrap" style="width: 105px;">Release Date</th>
                            <th class="pe-4 text-end" style="width: 105px;">Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentProjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark text-truncate" style="max-width: 185px;" title="<?php echo e($project->judul_anime); ?>">
                                        <?php echo e($project->judul_anime); ?>

                                    </div>
                                    <div class="text-muted" style="font-size: 0.75rem;"><?php echo e($project->musim_rilis ?? '-'); ?></div>
                                </td>
                                <td class="text-center text-muted small fw-semibold text-nowrap">
                                    <?php echo e($project->tahun_rilis ? $project->tahun_rilis->format('d-m-Y') : '-'); ?>

                                </td>
                                <td class="pe-4 text-end">
                                    <span class="badge rounded-pill text-bg-primary fw-normal"><?php echo e($project->tipe ?? '-'); ?></span>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-5">No project data available.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php if($chartYears->isNotEmpty()): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('yearlyProjectChart');
            if (!canvas) return;

            const ctx = canvas.getContext('2d');
            const years = <?php echo json_encode($chartYears, 15, 512) ?>;
            const totals = <?php echo json_encode($chartTotals, 15, 512) ?>;

            const gradient = ctx.createLinearGradient(0, 0, 0, 320);
            gradient.addColorStop(0, 'rgba(30, 79, 163, 0.92)');
            gradient.addColorStop(1, 'rgba(30, 79, 163, 0.25)');

            let currentType = 'bar';
            let chartInstance = null;

            function renderChart(type) {
                if (chartInstance) {
                    chartInstance.destroy();
                }

                chartInstance = new Chart(ctx, {
                    type: type,
                    data: {
                        labels: years,
                        datasets: [{
                            label: 'Anime Count',
                            data: totals,
                            backgroundColor: type === 'bar' ? gradient : 'rgba(30, 79, 163, 0.15)',
                            hoverBackgroundColor: '#1e4fa3',
                            borderColor: '#1e4fa3',
                            borderWidth: 2,
                            borderRadius: type === 'bar' ? 6 : 0,
                            maxBarThickness: 36,
                            fill: type === 'line',
                            tension: 0.35,
                            pointBackgroundColor: '#1e4fa3',
                            pointRadius: type === 'line' ? 4 : 0,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                padding: 10,
                                cornerRadius: 8,
                                displayColors: false,
                                callbacks: {
                                    title: function (items) {
                                        return 'Year ' + items[0].label;
                                    },
                                    label: function (context) {
                                        return 'Total Releases: ' + context.parsed.y + ' Anime';
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    maxRotation: 0,
                                    autoSkip: true,
                                    color: '#64748b',
                                    font: {
                                        size: 11,
                                        weight: '500'
                                    }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grace: '20%',
                                border: {
                                    display: false
                                },
                                grid: {
                                    color: '#f1f5f9'
                                },
                                ticks: {
                                    stepSize: 1,
                                    precision: 0,
                                    color: '#64748b',
                                    font: {
                                        size: 11
                                    }
                                }
                            }
                        }
                    }
                });
            }

            renderChart(currentType);

            const btnBar = document.getElementById('btnBarChart');
            const btnLine = document.getElementById('btnLineChart');

            btnBar.addEventListener('click', function () {
                if (currentType === 'bar') return;
                currentType = 'bar';
                btnBar.classList.replace('btn-outline-primary', 'btn-primary');
                btnBar.classList.add('active');
                btnLine.classList.replace('btn-primary', 'btn-outline-primary');
                btnLine.classList.remove('active');
                renderChart('bar');
            });

            btnLine.addEventListener('click', function () {
                if (currentType === 'line') return;
                currentType = 'line';
                btnLine.classList.replace('btn-outline-primary', 'btn-primary');
                btnLine.classList.add('active');
                btnBar.classList.replace('btn-primary', 'btn-outline-primary');
                btnBar.classList.remove('active');
                renderChart('line');
            });
        });
    </script>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documents\Pendidikan\Kuliah\SEMESTER III\Rekayasa Web\soal\resources\views/admin/page/dashboard.blade.php ENDPATH**/ ?>