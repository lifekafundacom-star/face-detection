<?php
/**
 * Live Attendance Tracking View
 * Group / Department wise breakdown with Camera Front Photos and Present vs Absent lists.
 */

$cards = $liveAttendanceCards ?? [];
$totalEmployees = count($cards);
$totalPresent = 0;
$totalAbsent = 0;
$totalBreak = 0;
$totalWorking = 0;

$groupedByDept = [];
$departmentsList = [];

foreach ($cards as $c) {
    $dept = trim((string) ($c['department'] ?: 'General'));
    if (!isset($groupedByDept[$dept])) {
        $groupedByDept[$dept] = [
            'present' => [],
            'absent' => [],
            'break' => [],
        ];
        $departmentsList[] = $dept;
    }

    $uiStatus = $c['ui_status'] ?? 'absent';
    if ($uiStatus === 'present') {
        $groupedByDept[$dept]['present'][] = $c;
        $totalPresent++;
        if (($c['current_status'] ?? '') === 'Working') {
            $totalWorking++;
        }
    } elseif ($uiStatus === 'on_break') {
        $groupedByDept[$dept]['break'][] = $c;
        $groupedByDept[$dept]['present'][] = $c; // Break is still present for the day
        $totalBreak++;
        $totalPresent++;
    } else {
        $groupedByDept[$dept]['absent'][] = $c;
        $totalAbsent++;
    }
}

ksort($groupedByDept);
sort($departmentsList);
?>

<style>
/* Live Attendance Styling */
.live-dashboard-shell {
    display: flex;
    flex-direction: column;
    gap: 20px;
    width: 100%;
}

.live-stats-bar {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 14px;
}

.live-stat-card {
    background: #0f172a;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
    transition: transform 0.2s ease, border-color 0.2s ease;
}

.live-stat-card:hover {
    transform: translateY(-2px);
    border-color: rgba(56, 189, 248, 0.3);
}

.live-stat-icon {
    width: 46px;
    height: 46px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    flex-shrink: 0;
}

.live-stat-info strong {
    font-size: 1.6rem;
    font-weight: 800;
    display: block;
    line-height: 1.1;
    color: #fff;
}

.live-stat-info span {
    font-size: 0.8rem;
    color: #94a3b8;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Control & Filter Strip */
.live-controls-strip {
    background: #0f172a;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    padding: 14px 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.live-filter-btn {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.82rem;
    font-weight: 700;
    border: 1px solid rgba(255, 255, 255, 0.12);
    background: rgba(255, 255, 255, 0.04);
    color: #94a3b8;
    cursor: pointer;
    transition: all 0.18s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.live-filter-btn:hover {
    background: rgba(255, 255, 255, 0.08);
    color: #fff;
}

.live-filter-btn.active {
    background: #0284c7;
    border-color: #38bdf8;
    color: #fff;
    box-shadow: 0 0 12px rgba(56, 189, 248, 0.35);
}

.live-filter-btn.active-present {
    background: #059669;
    border-color: #10b981;
    color: #fff;
    box-shadow: 0 0 12px rgba(16, 185, 129, 0.35);
}

.live-filter-btn.active-absent {
    background: #dc2626;
    border-color: #ef4444;
    color: #fff;
    box-shadow: 0 0 12px rgba(239, 68, 68, 0.35);
}

/* Department Group Box */
.dept-group-panel {
    background: #0f172a;
    border: 1px solid rgba(255, 255, 255, 0.09);
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    margin-bottom: 20px;
}

.dept-group-header {
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.95));
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    padding: 14px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.dept-group-title {
    display: flex;
    align-items: center;
    gap: 10px;
}

.dept-group-title h3 {
    margin: 0;
    font-size: 1.15rem;
    color: #fff;
    font-weight: 700;
}

.dept-badge-pill {
    font-size: 0.76rem;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.dept-columns-wrap {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0;
}

@media (max-width: 900px) {
    .dept-columns-wrap {
        grid-template-columns: 1fr;
    }
}

.dept-section {
    padding: 18px 20px;
}

.dept-section-present {
    border-right: 1px solid rgba(255, 255, 255, 0.08);
    background: rgba(16, 185, 129, 0.02);
}

.dept-section-absent {
    background: rgba(239, 68, 68, 0.02);
}

.dept-subhead {
    font-size: 0.82rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 8px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}

/* Employee Live Card Modernized */
.employee-card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 12px;
}

.emp-live-box {
    background: rgba(30, 41, 59, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 10px;
    padding: 12px 14px;
    display: flex;
    align-items: center;
    gap: 14px;
    text-decoration: none;
    color: inherit;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

.emp-live-box:hover {
    transform: translateY(-2px);
    background: rgba(30, 41, 59, 0.85);
    border-color: rgba(56, 189, 248, 0.4);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
}

.emp-live-box.is-present {
    border-left: 4px solid #10b981;
}

.emp-live-box.is-break {
    border-left: 4px solid #f59e0b;
}

.emp-live-box.is-absent {
    border-left: 4px solid #ef4444;
}

/* Front Photo Avatar */
.emp-photo-container {
    position: relative;
    width: 60px;
    height: 60px;
    flex-shrink: 0;
}

.emp-front-photo {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    display: block;
    border: 2px solid rgba(255, 255, 255, 0.15);
    background: #1e293b;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
}

.emp-front-photo.present-ring {
    border-color: #10b981;
    box-shadow: 0 0 10px rgba(16, 185, 129, 0.4);
}

.emp-front-photo.break-ring {
    border-color: #f59e0b;
    box-shadow: 0 0 10px rgba(245, 158, 11, 0.4);
}

.emp-front-photo.absent-ring {
    border-color: #ef4444;
    filter: grayscale(40%);
    opacity: 0.85;
}

.emp-initials-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    font-weight: 800;
    color: #fff;
    border: 2px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
}

/* Camera Badge on Photo */
.cam-indicator-badge {
    position: absolute;
    bottom: -2px;
    right: -2px;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #0284c7;
    border: 2px solid #0f172a;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.62rem;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.5);
}

.live-pulse-dot {
    position: absolute;
    top: 0px;
    left: 0px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #10b981;
    border: 2px solid #0f172a;
    box-shadow: 0 0 8px #10b981;
    animation: livePulse 1.8s infinite;
}

@keyframes livePulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    70% { transform: scale(1.15); box-shadow: 0 0 0 7px rgba(16, 185, 129, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
}

.emp-details-col {
    flex: 1;
    min-width: 0;
}

.emp-name-text {
    font-size: 0.95rem;
    font-weight: 700;
    color: #fff;
    margin: 0 0 3px 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.emp-sub-meta {
    font-size: 0.76rem;
    color: #94a3b8;
    margin-bottom: 5px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.emp-timing-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.74rem;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 4px;
}

.empty-dept-msg {
    color: #64748b;
    font-size: 0.82rem;
    font-style: italic;
    padding: 14px 10px;
    text-align: center;
    border: 1px dashed rgba(255, 255, 255, 0.06);
    border-radius: 8px;
}
</style>

<div class="live-dashboard-shell">
    <!-- Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
        <div>
            <p class="eyebrow" style="color: #38bdf8; display: flex; align-items: center; gap: 6px;">
                <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #10b981; animation: livePulse 1.5s infinite;"></span>
                Live Face Recognition Monitoring
            </p>
            <h1 style="margin: 0; font-size: 1.6rem; color: #fff;">Live Attendance Tracking</h1>
            <p style="color: var(--text-muted); font-size: 0.88rem; margin-top: 4px;">
                Camera front photo ke sath kaun se group se kitne log <strong>Present</strong> aur <strong>Absent</strong> hain.
            </p>
        </div>

        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <a href="<?= htmlspecialchars(($basePath ?? '') . '/attendance/scan') ?>" class="btn btn-primary btn-small" style="display: inline-flex; align-items: center; gap: 6px; background: linear-gradient(135deg, #0284c7, #2563eb); border: 1px solid #38bdf8;">
                <i class="fa-solid fa-camera"></i> Open Attendance Scanner
            </a>
            <button type="button" class="btn btn-light btn-small" onclick="window.location.reload()" title="Refresh live status">
                <i class="fa-solid fa-rotate-right"></i> Refresh Now
            </button>
        </div>
    </div>

    <!-- 1. Top Executive Metrics Cards -->
    <section class="live-stats-bar">
        <article class="live-stat-card">
            <div class="live-stat-icon" style="background: rgba(59, 130, 246, 0.15); color: #60a5fa;">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="live-stat-info">
                <strong><?= $totalEmployees ?></strong>
                <span>Total Staff</span>
            </div>
        </article>

        <article class="live-stat-card" style="border-left: 4px solid #10b981;">
            <div class="live-stat-icon" style="background: rgba(16, 185, 129, 0.15); color: #10b981;">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="live-stat-info">
                <strong style="color: #10b981;"><?= $totalPresent ?></strong>
                <span style="color: #6ee7b7;">Present Today</span>
            </div>
        </article>

        <article class="live-stat-card" style="border-left: 4px solid #ef4444;">
            <div class="live-stat-icon" style="background: rgba(239, 68, 68, 0.15); color: #ef4444;">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
            <div class="live-stat-info">
                <strong style="color: #ef4444;"><?= $totalAbsent ?></strong>
                <span style="color: #fca5a5;">Absent Today</span>
            </div>
        </article>

        <article class="live-stat-card" style="border-left: 4px solid #f59e0b;">
            <div class="live-stat-icon" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b;">
                <i class="fa-solid fa-mug-hot"></i>
            </div>
            <div class="live-stat-info">
                <strong style="color: #f59e0b;"><?= $totalBreak ?></strong>
                <span style="color: #fcd34d;">On Break</span>
            </div>
        </article>

        <article class="live-stat-card">
            <div class="live-stat-icon" style="background: rgba(168, 85, 247, 0.15); color: #c084fc;">
                <i class="fa-solid fa-sitemap"></i>
            </div>
            <div class="live-stat-info">
                <strong><?= count($groupedByDept) ?></strong>
                <span>Work Groups</span>
            </div>
        </article>
    </section>

    <!-- 2. Controls & Filter Bar -->
    <section class="live-controls-strip">
        <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
            <span style="font-size: 0.8rem; font-weight: 700; color: #94a3b8; text-transform: uppercase;">
                <i class="fa-solid fa-filter" style="color: #38bdf8;"></i> Filter View:
            </span>
            <button type="button" class="live-filter-btn active" onclick="applyStatusFilter('all', this)">
                All Staff (<?= $totalEmployees ?>)
            </button>
            <button type="button" class="live-filter-btn" onclick="applyStatusFilter('present', this)">
                <span style="color: #10b981;">●</span> Present Only (<?= $totalPresent ?>)
            </button>
            <button type="button" class="live-filter-btn" onclick="applyStatusFilter('absent', this)">
                <span style="color: #ef4444;">●</span> Absent Only (<?= $totalAbsent ?>)
            </button>
        </div>

        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <!-- Department Dropdown -->
            <select id="departmentSelectFilter" onchange="filterDepartment(this.value)" style="padding: 7px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.15); background: #1e293b; color: #fff; font-size: 0.84rem; font-weight: 600;">
                <option value="all">🏢 All Groups / Departments</option>
                <?php foreach ($departmentsList as $dName): ?>
                    <option value="<?= htmlspecialchars($dName) ?>">Group: <?= htmlspecialchars($dName) ?></option>
                <?php endforeach; ?>
            </select>

            <!-- Search employee -->
            <div style="position: relative;">
                <input type="text" id="liveSearchInput" onkeyup="searchEmployees(this.value)" placeholder="Search employee..." style="padding: 7px 12px 7px 30px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.15); background: #1e293b; color: #fff; font-size: 0.84rem; width: 170px;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 10px; top: 10px; color: #64748b; font-size: 0.78rem;"></i>
            </div>
        </div>
    </section>

    <!-- 3. Group / Department Wise Breakdown (Present & Absent ALAG-ALAG) -->
    <div id="departmentsContainer">
        <?php foreach ($groupedByDept as $deptName => $deptData): ?>
            <?php
                $deptPresentCount = count($deptData['present']);
                $deptAbsentCount = count($deptData['absent']);
                $deptTotalCount = $deptPresentCount + $deptAbsentCount;
            ?>
            <section class="dept-group-panel" data-department="<?= htmlspecialchars($deptName) ?>">
                <!-- Department Group Header -->
                <div class="dept-group-header">
                    <div class="dept-group-title">
                        <div style="width: 34px; height: 34px; border-radius: 8px; background: rgba(56, 189, 248, 0.15); color: #38bdf8; display: flex; align-items: center; justify-content: center; font-size: 1rem;">
                            <i class="fa-solid fa-users-rectangle"></i>
                        </div>
                        <div>
                            <h3>Group: <?= htmlspecialchars($deptName) ?></h3>
                            <small style="color: #94a3b8; font-size: 0.78rem;">Total <?= $deptTotalCount ?> Team Members</small>
                        </div>
                    </div>

                    <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                        <span class="dept-badge-pill" style="background: rgba(16, 185, 129, 0.15); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.35);">
                            <i class="fa-solid fa-circle-check"></i> Present: <?= $deptPresentCount ?>
                        </span>
                        <span class="dept-badge-pill" style="background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.35);">
                            <i class="fa-solid fa-circle-xmark"></i> Absent: <?= $deptAbsentCount ?>
                        </span>
                    </div>
                </div>

                <!-- Two Distinct Columns: PRESENT ALAG, ABSENT ALAG -->
                <div class="dept-columns-wrap">
                    <!-- Column 1: PRESENT MEMBERS -->
                    <div class="dept-section dept-section-present" data-section-type="present">
                        <div class="dept-subhead" style="color: #10b981;">
                            <span><i class="fa-solid fa-user-check"></i> Present Staff (<?= $deptPresentCount ?>)</span>
                            <span style="font-size: 0.72rem; color: #6ee7b7; text-transform: none; font-weight: 600;">Camera verified</span>
                        </div>

                        <?php if (empty($deptData['present'])): ?>
                            <div class="empty-dept-msg">
                                <i class="fa-solid fa-user-slash" style="opacity: 0.5; margin-right: 4px;"></i> Is group me abhi tak koi employee present nahi hua hai.
                            </div>
                        <?php else: ?>
                            <div class="employee-card-grid">
                                <?php foreach ($deptData['present'] as $emp): ?>
                                    <?php
                                        // Priority: Camera captured face reference image -> Profile thumbnail -> Profile image
                                        $cameraPhoto = '';
                                        $isCameraCaptured = false;
                                        if (!empty($emp['face_reference_thumbnail'])) {
                                            $cameraPhoto = ($basePath ?? '') . $emp['face_reference_thumbnail'];
                                            $isCameraCaptured = true;
                                        } elseif (!empty($emp['face_reference_image'])) {
                                            $cameraPhoto = ($basePath ?? '') . $emp['face_reference_image'];
                                            $isCameraCaptured = true;
                                        } elseif (!empty($emp['profile_thumbnail'])) {
                                            $cameraPhoto = ($basePath ?? '') . $emp['profile_thumbnail'];
                                        } elseif (!empty($emp['profile_image'])) {
                                            $cameraPhoto = ($basePath ?? '') . $emp['profile_image'];
                                        } elseif (!empty($emp['profile_image_path'])) {
                                            $cameraPhoto = ($basePath ?? '') . $emp['profile_image_path'];
                                        }

                                        $isBreak = (($emp['ui_status'] ?? '') === 'on_break');
                                        $ringClass = $isBreak ? 'break-ring' : 'present-ring';
                                        $cardBorderClass = $isBreak ? 'is-break' : 'is-present';
                                    ?>
                                    <a href="<?= htmlspecialchars(($basePath ?? '') . '/attendance/employee/' . (int) $emp['id']) ?>" 
                                       class="emp-live-box <?= $cardBorderClass ?>"
                                       data-status="present"
                                       data-name="<?= htmlspecialchars(strtolower($emp['name'])) ?>"
                                       title="Click to view detailed attendance history for <?= htmlspecialchars($emp['name']) ?>">
                                        
                                        <!-- Photo with Live Badge -->
                                        <div class="emp-photo-container">
                                            <span class="live-pulse-dot" style="<?= $isBreak ? 'background: #f59e0b; box-shadow: 0 0 8px #f59e0b;' : '' ?>"></span>
                                            <?php if ($cameraPhoto): ?>
                                                <img src="<?= htmlspecialchars($cameraPhoto) ?>" alt="<?= htmlspecialchars($emp['name']) ?>" class="emp-front-photo <?= $ringClass ?>">
                                            <?php else: ?>
                                                <div class="emp-initials-avatar <?= $ringClass ?>" style="background: linear-gradient(135deg, #059669, #0284c7);">
                                                    <?= htmlspecialchars(strtoupper(substr($emp['name'], 0, 1))) ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if ($isCameraCaptured): ?>
                                                <span class="cam-indicator-badge" title="Camera Face Enrolled Photo">
                                                    <i class="fa-solid fa-camera"></i>
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Details -->
                                        <div class="emp-details-col">
                                            <h4 class="emp-name-text"><?= htmlspecialchars($emp['name']) ?></h4>
                                            <div class="emp-sub-meta">
                                                <?= htmlspecialchars($emp['employee_code'] ?? 'EMP') ?> • <?= htmlspecialchars($emp['designation'] ?: 'Team Member') ?>
                                            </div>
                                            <div style="display: flex; flex-wrap: wrap; gap: 4px; align-items: center;">
                                                <?php if (!empty($emp['clock_in'])): ?>
                                                    <span class="emp-timing-badge" style="background: rgba(16, 185, 129, 0.15); color: #10b981; border: 1px solid rgba(16,185,129,0.3);">
                                                        <i class="fa-solid fa-right-to-bracket"></i> In: <?= date('h:i A', strtotime($emp['clock_in'])) ?>
                                                    </span>
                                                <?php endif; ?>
                                                
                                                <?php if ($isBreak): ?>
                                                    <span class="emp-timing-badge" style="background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.3);">
                                                        <i class="fa-solid fa-mug-hot"></i> On Break
                                                    </span>
                                                <?php else: ?>
                                                    <span class="emp-timing-badge" style="background: rgba(56, 189, 248, 0.12); color: #38bdf8;">
                                                        <i class="fa-solid fa-clock"></i> <?= htmlspecialchars($emp['work_time'] ?? '00:00:00') ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Column 2: ABSENT MEMBERS -->
                    <div class="dept-section dept-section-absent" data-section-type="absent">
                        <div class="dept-subhead" style="color: #ef4444;">
                            <span><i class="fa-solid fa-user-xmark"></i> Absent Staff (<?= $deptAbsentCount ?>)</span>
                            <span style="font-size: 0.72rem; color: #fca5a5; text-transform: none; font-weight: 600;">Not punched today</span>
                        </div>

                        <?php if (empty($deptData['absent'])): ?>
                            <div class="empty-dept-msg" style="color: #10b981; border-color: rgba(16, 185, 129, 0.15); background: rgba(16, 185, 129, 0.04);">
                                <i class="fa-solid fa-check-double" style="margin-right: 4px;"></i> Great! Is group ke sabhi employees present hain.
                            </div>
                        <?php else: ?>
                            <div class="employee-card-grid">
                                <?php foreach ($deptData['absent'] as $emp): ?>
                                    <?php
                                        // Priority: Camera captured face reference image -> Profile thumbnail -> Profile image
                                        $cameraPhoto = '';
                                        $isCameraCaptured = false;
                                        if (!empty($emp['face_reference_thumbnail'])) {
                                            $cameraPhoto = ($basePath ?? '') . $emp['face_reference_thumbnail'];
                                            $isCameraCaptured = true;
                                        } elseif (!empty($emp['face_reference_image'])) {
                                            $cameraPhoto = ($basePath ?? '') . $emp['face_reference_image'];
                                            $isCameraCaptured = true;
                                        } elseif (!empty($emp['profile_thumbnail'])) {
                                            $cameraPhoto = ($basePath ?? '') . $emp['profile_thumbnail'];
                                        } elseif (!empty($emp['profile_image'])) {
                                            $cameraPhoto = ($basePath ?? '') . $emp['profile_image'];
                                        } elseif (!empty($emp['profile_image_path'])) {
                                            $cameraPhoto = ($basePath ?? '') . $emp['profile_image_path'];
                                        }
                                    ?>
                                    <a href="<?= htmlspecialchars(($basePath ?? '') . '/attendance/employee/' . (int) $emp['id']) ?>" 
                                       class="emp-live-box is-absent"
                                       data-status="absent"
                                       data-name="<?= htmlspecialchars(strtolower($emp['name'])) ?>"
                                       title="Click to view detailed attendance history for <?= htmlspecialchars($emp['name']) ?>">
                                        
                                        <!-- Photo -->
                                        <div class="emp-photo-container">
                                            <?php if ($cameraPhoto): ?>
                                                <img src="<?= htmlspecialchars($cameraPhoto) ?>" alt="<?= htmlspecialchars($emp['name']) ?>" class="emp-front-photo absent-ring">
                                            <?php else: ?>
                                                <div class="emp-initials-avatar absent-ring" style="background: linear-gradient(135deg, #7f1d1d, #991b1b);">
                                                    <?= htmlspecialchars(strtoupper(substr($emp['name'], 0, 1))) ?>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ($isCameraCaptured): ?>
                                                <span class="cam-indicator-badge" title="Camera Face Enrolled Photo" style="background: #475569;">
                                                    <i class="fa-solid fa-camera"></i>
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Details -->
                                        <div class="emp-details-col">
                                            <h4 class="emp-name-text" style="color: #cbd5e1;"><?= htmlspecialchars($emp['name']) ?></h4>
                                            <div class="emp-sub-meta">
                                                <?= htmlspecialchars($emp['employee_code'] ?? 'EMP') ?> • <?= htmlspecialchars($emp['designation'] ?: 'Team Member') ?>
                                            </div>
                                            <div>
                                                <span class="emp-timing-badge" style="background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239,68,68,0.3);">
                                                    <i class="fa-solid fa-circle-xmark"></i> Absent Today
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>

        <?php if (empty($groupedByDept)): ?>
            <div style="background: #0f172a; border-radius: 12px; padding: 40px; text-align: center; color: var(--text-muted);">
                <i class="fa-solid fa-users-slash" style="font-size: 2.5rem; color: #64748b; margin-bottom: 12px; display: block;"></i>
                No employee records found for today's live tracking.
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Live Status Filter (All / Present / Absent)
function applyStatusFilter(status, btnElement) {
    document.querySelectorAll('.live-filter-btn').forEach(b => {
        b.classList.remove('active', 'active-present', 'active-absent');
    });

    if (status === 'present') {
        btnElement.classList.add('active-present');
    } else if (status === 'absent') {
        btnElement.classList.add('active-absent');
    } else {
        btnElement.classList.add('active');
    }

    const presentSections = document.querySelectorAll('.dept-section-present');
    const absentSections = document.querySelectorAll('.dept-section-absent');
    const deptPanels = document.querySelectorAll('.dept-group-panel');

    if (status === 'present') {
        presentSections.forEach(s => s.style.display = 'block');
        absentSections.forEach(s => s.style.display = 'none');
    } else if (status === 'absent') {
        presentSections.forEach(s => s.style.display = 'none');
        absentSections.forEach(s => s.style.display = 'block');
    } else {
        presentSections.forEach(s => s.style.display = 'block');
        absentSections.forEach(s => s.style.display = 'block');
    }
}

// Department Dropdown Filter
function filterDepartment(deptName) {
    const panels = document.querySelectorAll('.dept-group-panel');
    panels.forEach(panel => {
        const panelDept = panel.getAttribute('data-department');
        if (deptName === 'all' || panelDept === deptName) {
            panel.style.display = 'block';
        } else {
            panel.style.display = 'none';
        }
    });
}

// Live Search Filter
function searchEmployees(keyword) {
    const q = keyword.trim().toLowerCase();
    const cards = document.querySelectorAll('.emp-live-box');
    cards.forEach(card => {
        const name = card.getAttribute('data-name') || '';
        if (!q || name.includes(q)) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

// Auto-refresh every 30 seconds for live attendance monitoring
setInterval(() => {
    // Only reload if user isn't actively typing or interacting
    const activeEl = document.activeElement;
    if (activeEl && (activeEl.tagName === 'INPUT' || activeEl.tagName === 'SELECT')) {
        return;
    }
    window.location.reload();
}, 30000);
</script>
