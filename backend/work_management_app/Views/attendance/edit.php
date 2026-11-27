<?php
// backend/work_management_app/Views/attendance/edit.php

$records = $records ?? [];
$employees = $employees ?? [];
$departments = $departments ?? [];
$filters = $filters ?? [];
$summary = $summary ?? [];
$isAdmin = !empty($isAdmin);

$fromDate = $filters['from_date'] ?? date('Y-m-01');
$toDate = $filters['to_date'] ?? date('Y-m-d');
$selectedUserId = (string) ($filters['user_id'] ?? '');
$selectedStatus = (string) ($filters['status'] ?? '');
$selectedDept = (string) ($filters['department'] ?? '');
$searchQuery = (string) ($filters['search'] ?? '');
?>

<div class="attendance-edit-page">
    <!-- 1. Header Banner -->
    <section class="panel edit-hero-panel" style="margin-bottom: 22px; background: linear-gradient(135deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.98)); border: 1px solid rgba(59, 130, 246, 0.25); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.35); border-radius: 12px; padding: 22px 24px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
            <div>
                <p class="eyebrow" style="color: #60a5fa; font-weight: 700; margin-bottom: 6px; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-user-pen"></i> Attendance Management & Editor
                </p>
                <h1 style="font-size: 1.5rem; margin: 0 0 6px 0; color: #fff; font-weight: 800;">
                    Edit Attendance Records <span style="font-size: 0.95rem; font-weight: 500; color: #94a3b8;">(हाजिरी एडिट व प्रबंध)</span>
                </h1>
                <p style="color: var(--text-muted); font-size: 0.88rem; margin: 0; max-width: 780px;">
                    Kisi bhi employee ki attendance modify karein — <strong>Punch In / Out</strong> time badlein, <strong>Status</strong> (Present, Late, Half Day, Absent, On Leave) change karein, ya <strong>Manual Punch</strong> add karein.
                </p>
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <?php if ($isAdmin): ?>
                    <button type="button" class="btn btn-primary" onclick="openAddAttendanceModal()" style="background: linear-gradient(135deg, #10b981, #059669); border: none; font-weight: 700; padding: 10px 18px; border-radius: 8px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35); cursor: pointer;">
                        <i class="fa-solid fa-plus-circle"></i> + Add Manual Attendance
                    </button>
                <?php endif; ?>
                <a href="<?= htmlspecialchars(($basePath ?? '') . '/attendance') ?>" class="btn btn-light" style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px;">
                    <i class="fa-solid fa-clipboard-user"></i> Attendance Overview
                </a>
                <a href="<?= htmlspecialchars(($basePath ?? '') . '/reports/attendance') ?>" class="btn btn-light" style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px;">
                    <i class="fa-solid fa-chart-pie"></i> Reports
                </a>
            </div>
        </div>
    </section>

    <!-- 2. Summary KPI Grid -->
    <section class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 22px;">
        <article class="stat-card" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 10px; padding: 14px 16px;">
            <span style="color: #94a3b8; font-size: 0.8rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Total Records</span>
            <strong style="font-size: 1.6rem; color: #38bdf8; display: block; margin: 4px 0;"><?= (int) ($summary['total'] ?? 0) ?></strong>
            <small style="color: var(--text-muted); font-size: 0.78rem;">In selected date range</small>
        </article>
        <article class="stat-card" style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 10px; padding: 14px 16px;">
            <span style="color: #34d399; font-size: 0.8rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Present</span>
            <strong style="font-size: 1.6rem; color: #10b981; display: block; margin: 4px 0;"><?= (int) ($summary['present'] ?? 0) ?></strong>
            <small style="color: #6ee7b7; font-size: 0.78rem;">On-time staff</small>
        </article>
        <article class="stat-card" style="background: rgba(245, 158, 11, 0.08); border: 1px solid rgba(245, 158, 11, 0.25); border-radius: 10px; padding: 14px 16px;">
            <span style="color: #fbbf24; font-size: 0.8rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Late</span>
            <strong style="font-size: 1.6rem; color: #f59e0b; display: block; margin: 4px 0;"><?= (int) ($summary['late'] ?? 0) ?></strong>
            <small style="color: #fde68a; font-size: 0.78rem;">Late arrivals</small>
        </article>
        <article class="stat-card" style="background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.25); border-radius: 10px; padding: 14px 16px;">
            <span style="color: #f87171; font-size: 0.8rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Absent</span>
            <strong style="font-size: 1.6rem; color: #ef4444; display: block; margin: 4px 0;"><?= (int) ($summary['absent'] ?? 0) ?></strong>
            <small style="color: #fca5a5; font-size: 0.78rem;">Missing records</small>
        </article>
        <article class="stat-card" style="background: rgba(168, 85, 247, 0.08); border: 1px solid rgba(168, 85, 247, 0.25); border-radius: 10px; padding: 14px 16px;">
            <span style="color: #c084fc; font-size: 0.8rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Half Day / Leave</span>
            <strong style="font-size: 1.6rem; color: #a855f7; display: block; margin: 4px 0;"><?= (int) (($summary['half_day'] ?? 0) + ($summary['on_leave'] ?? 0)) ?></strong>
            <small style="color: #d8b4fe; font-size: 0.78rem;">Special status</small>
        </article>
        <article class="stat-card" style="background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.25); border-radius: 10px; padding: 14px 16px;">
            <span style="color: #60a5fa; font-size: 0.8rem; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Total Net Work</span>
            <strong style="font-size: 1.45rem; color: #3b82f6; display: block; margin: 4px 0;"><?= htmlspecialchars($summary['total_work_time'] ?? '00:00:00') ?></strong>
            <small style="color: #93c5fd; font-size: 0.78rem;">Logged hours</small>
        </article>
    </section>

    <!-- 3. Filter & Search Panel -->
    <section class="panel filter-panel" style="margin-bottom: 22px; background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; padding: 18px 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
            <h3 style="font-size: 1.05rem; margin: 0; color: #f8fafc; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-filter" style="color: #38bdf8;"></i> Search & Filter Attendance
            </h3>
            <!-- Quick Date Presets -->
            <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                <button type="button" class="btn btn-small btn-light" onclick="setDatePreset('today')" style="font-size: 0.78rem; padding: 4px 10px;">Today</button>
                <button type="button" class="btn btn-small btn-light" onclick="setDatePreset('yesterday')" style="font-size: 0.78rem; padding: 4px 10px;">Yesterday</button>
                <button type="button" class="btn btn-small btn-light" onclick="setDatePreset('this_week')" style="font-size: 0.78rem; padding: 4px 10px;">This Week</button>
                <button type="button" class="btn btn-small btn-light" onclick="setDatePreset('this_month')" style="font-size: 0.78rem; padding: 4px 10px;">This Month</button>
            </div>
        </div>

        <form id="attendanceFilterForm" method="GET" action="<?= htmlspecialchars(($basePath ?? '') . '/attendance/edit') ?>" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; align-items: flex-end;">
            <label class="field" style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 0.82rem; font-weight: 600; color: #cbd5e1;">From Date</span>
                <input type="date" id="filterFromDate" name="from_date" value="<?= htmlspecialchars($fromDate) ?>" style="padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.15); background: rgba(15,23,42,0.8); color: #fff;">
            </label>

            <label class="field" style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 0.82rem; font-weight: 600; color: #cbd5e1;">To Date</span>
                <input type="date" id="filterToDate" name="to_date" value="<?= htmlspecialchars($toDate) ?>" style="padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.15); background: rgba(15,23,42,0.8); color: #fff;">
            </label>

            <label class="field" style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 0.82rem; font-weight: 600; color: #cbd5e1;">Employee</span>
                <select name="user_id" style="padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.15); background: rgba(15,23,42,0.8); color: #fff;">
                    <option value="">All Employees</option>
                    <?php foreach ($employees as $emp): ?>
                        <option value="<?= (int) $emp['id'] ?>" <?= $selectedUserId === (string) $emp['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($emp['name']) ?> (<?= htmlspecialchars($emp['employee_code'] ?? 'ID:' . $emp['id']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="field" style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 0.82rem; font-weight: 600; color: #cbd5e1;">Status</span>
                <select name="status" style="padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.15); background: rgba(15,23,42,0.8); color: #fff;">
                    <option value="">All Statuses</option>
                    <option value="present" <?= $selectedStatus === 'present' ? 'selected' : '' ?>>Present</option>
                    <option value="late" <?= $selectedStatus === 'late' ? 'selected' : '' ?>>Late</option>
                    <option value="absent" <?= $selectedStatus === 'absent' ? 'selected' : '' ?>>Absent</option>
                    <option value="half_day" <?= $selectedStatus === 'half_day' ? 'selected' : '' ?>>Half Day</option>
                    <option value="on_leave" <?= $selectedStatus === 'on_leave' ? 'selected' : '' ?>>On Leave</option>
                </select>
            </label>

            <label class="field" style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 0.82rem; font-weight: 600; color: #cbd5e1;">Department</span>
                <select name="department" style="padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.15); background: rgba(15,23,42,0.8); color: #fff;">
                    <option value="">All Departments</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= htmlspecialchars($dept['department']) ?>" <?= $selectedDept === $dept['department'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dept['department']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="field" style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 0.82rem; font-weight: 600; color: #cbd5e1;">Search Text</span>
                <input type="text" name="search" value="<?= htmlspecialchars($searchQuery) ?>" placeholder="Name, code, or email..." style="padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.15); background: rgba(15,23,42,0.8); color: #fff;">
            </label>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-primary" style="padding: 9px 16px; border-radius: 6px; font-weight: 700; flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                    <i class="fa-solid fa-magnifying-glass"></i> Filter
                </button>
                <a href="<?= htmlspecialchars(($basePath ?? '') . '/attendance/edit') ?>" class="btn btn-light" style="padding: 9px 14px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; gap: 4px;" title="Reset Filters">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </section>

    <!-- 4. Attendance Records Table Panel -->
    <section class="panel" style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; padding: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
            <div>
                <h2 style="font-size: 1.2rem; margin: 0; color: #f8fafc; font-weight: 800;">
                    Attendance Records (<?= count($records) ?>)
                </h2>
                <small style="color: var(--text-muted); font-size: 0.82rem;">Click <strong>Edit</strong> button on any row to change punch times, status, or break duration.</small>
            </div>
            <div>
                <span class="badge" style="background: rgba(56, 189, 248, 0.15); color: #38bdf8; font-weight: 700; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem;">
                    Showing: <?= htmlspecialchars($fromDate) ?> to <?= htmlspecialchars($toDate) ?>
                </span>
            </div>
        </div>

        <div class="table-wrap" style="overflow-x: auto; border-radius: 8px;">
            <table id="editableAttendanceTable" style="width: 100%; border-collapse: separate; border-spacing: 0; text-align: left;">
                <thead>
                    <tr style="background: rgba(15, 23, 42, 0.8); color: #94a3b8; font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <th style="padding: 12px 14px; border-bottom: 2px solid rgba(255,255,255,0.08);">Employee</th>
                        <th style="padding: 12px 14px; border-bottom: 2px solid rgba(255,255,255,0.08);">Date & Day</th>
                        <th style="padding: 12px 14px; border-bottom: 2px solid rgba(255,255,255,0.08);">Status</th>
                        <th style="padding: 12px 14px; border-bottom: 2px solid rgba(255,255,255,0.08);">Shift</th>
                        <th style="padding: 12px 14px; border-bottom: 2px solid rgba(255,255,255,0.08);">Clock In</th>
                        <th style="padding: 12px 14px; border-bottom: 2px solid rgba(255,255,255,0.08);">Clock Out</th>
                        <th style="padding: 12px 14px; border-bottom: 2px solid rgba(255,255,255,0.08);">Break</th>
                        <th style="padding: 12px 14px; border-bottom: 2px solid rgba(255,255,255,0.08);">Net Hours</th>
                        <th style="padding: 12px 14px; border-bottom: 2px solid rgba(255,255,255,0.08);">Overtime</th>
                        <th style="padding: 12px 14px; border-bottom: 2px solid rgba(255,255,255,0.08);">Remarks</th>
                        <th style="padding: 12px 14px; border-bottom: 2px solid rgba(255,255,255,0.08); text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="11" style="text-align: center; padding: 45px 20px; color: #94a3b8; font-style: italic;">
                                <i class="fa-solid fa-clipboard-question" style="font-size: 2.5rem; display: block; margin-bottom: 12px; opacity: 0.4;"></i>
                                No attendance records found matching your filters.
                                <?php if ($isAdmin): ?>
                                    <div style="margin-top: 14px;">
                                        <button type="button" class="btn btn-primary btn-small" onclick="openAddAttendanceModal()">
                                            <i class="fa-solid fa-plus"></i> Add Manual Attendance
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $entry): ?>
                            <?php
                                $status = $entry['status'] ?? 'present';
                                $isSunday = (date('w', strtotime($entry['date'])) == 0);
                                $statusBg = '#10b981';
                                $statusColor = '#fff';
                                if ($status === 'late') { $statusBg = '#f59e0b'; }
                                elseif ($status === 'absent') { $statusBg = '#ef4444'; }
                                elseif ($status === 'half_day') { $statusBg = '#8b5cf6'; }
                                elseif ($status === 'on_leave') { $statusBg = '#06b6d4'; }

                                $empImg = '';
                                if (!empty($entry['profile_thumbnail'])) {
                                    $empImg = ($basePath ?? '') . $entry['profile_thumbnail'];
                                } elseif (!empty($entry['profile_image'])) {
                                    $empImg = ($basePath ?? '') . $entry['profile_image'];
                                }
                            ?>
                            <tr id="attendance-row-<?= (int) $entry['id'] ?>" style="border-bottom: 1px solid rgba(255,255,255,0.05); transition: background 0.15s ease;" onmouseover="this.style.background='rgba(255,255,255,0.03)'" onmouseout="this.style.background='transparent'">
                                <!-- Employee -->
                                <td style="padding: 12px 14px;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 36px; height: 36px; border-radius: 50%; background: #3b82f6; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #fff; overflow: hidden; flex-shrink: 0; font-size: 0.85rem;">
                                            <?php if ($empImg): ?>
                                                <img src="<?= htmlspecialchars($empImg) ?>" alt="<?= htmlspecialchars($entry['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                            <?php else: ?>
                                                <?= htmlspecialchars(strtoupper(substr($entry['name'] ?? 'U', 0, 1))) ?>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <strong style="color: #f8fafc; font-size: 0.92rem; display: block;"><?= htmlspecialchars($entry['name']) ?></strong>
                                            <span style="color: #94a3b8; font-size: 0.76rem;">
                                                <?= htmlspecialchars($entry['designation'] ?: ($entry['department'] ?: 'Staff')) ?>
                                                <?php if (!empty($entry['employee_code'])): ?>
                                                    • <?= htmlspecialchars($entry['employee_code']) ?>
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Date & Day -->
                                <td style="padding: 12px 14px;">
                                    <strong style="color: <?= $isSunday ? '#fb7185' : '#f8fafc' ?>; font-size: 0.9rem; display: block;">
                                        <?= date('d M Y', strtotime($entry['date'])) ?>
                                    </strong>
                                    <span class="badge" style="font-size: 0.72rem; padding: 2px 6px; border-radius: 4px; <?= $isSunday ? 'background: rgba(244, 63, 94, 0.2); color: #fb7185;' : 'background: rgba(255,255,255,0.06); color: var(--text-muted);' ?>">
                                        <?= date('l', strtotime($entry['date'])) ?>
                                    </span>
                                </td>

                                <!-- Status Badge -->
                                <td style="padding: 12px 14px;">
                                    <span class="badge" style="background: <?= $statusBg ?>22; color: <?= $statusBg ?>; border: 1px solid <?= $statusBg ?>44; font-weight: 700; padding: 4px 10px; border-radius: 6px; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 4px;">
                                        <?php if ($status === 'present'): ?>
                                            <i class="fa-solid fa-circle-check"></i>
                                        <?php elseif ($status === 'late'): ?>
                                            <i class="fa-solid fa-clock"></i>
                                        <?php elseif ($status === 'absent'): ?>
                                            <i class="fa-solid fa-circle-xmark"></i>
                                        <?php elseif ($status === 'half_day'): ?>
                                            <i class="fa-solid fa-hourglass-half"></i>
                                        <?php elseif ($status === 'on_leave'): ?>
                                            <i class="fa-solid fa-plane-departure"></i>
                                        <?php endif; ?>
                                        <?= htmlspecialchars(ucwords(str_replace('_', ' ', $status))) ?>
                                    </span>
                                </td>

                                <!-- Shift -->
                                <td style="padding: 12px 14px; font-size: 0.85rem; color: #cbd5e1;">
                                    <?= htmlspecialchars($entry['shift_name'] ?: 'General') ?>
                                </td>

                                <!-- Clock In -->
                                <td style="padding: 12px 14px;">
                                    <?php if (!empty($entry['clock_in'])): ?>
                                        <span style="font-weight: 700; color: <?= $status === 'late' ? '#f59e0b' : '#34d399' ?>; font-size: 0.88rem;">
                                            <?= date('h:i A', strtotime($entry['clock_in'])) ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color: #64748b; font-style: italic;">--:--</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Clock Out -->
                                <td style="padding: 12px 14px;">
                                    <?php if (!empty($entry['clock_out'])): ?>
                                        <span style="font-weight: 700; color: #60a5fa; font-size: 0.88rem;">
                                            <?= date('h:i A', strtotime($entry['clock_out'])) ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color: #64748b; font-style: italic;">--:--</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Break -->
                                <td style="padding: 12px 14px; font-size: 0.84rem; color: #94a3b8;">
                                    <?= htmlspecialchars($entry['break_time'] ?? '00:00:00') ?>
                                </td>

                                <!-- Net Work Hours -->
                                <td style="padding: 12px 14px;">
                                    <strong style="color: #f8fafc; font-size: 0.9rem;">
                                        <?= htmlspecialchars($entry['net_hours'] ?? '00:00:00') ?>
                                    </strong>
                                </td>

                                <!-- Overtime -->
                                <td style="padding: 12px 14px;">
                                    <?php if (!empty($entry['has_overtime'])): ?>
                                        <span class="badge" style="background: rgba(245, 158, 11, 0.2); color: #fbbf24; font-weight: 700; padding: 3px 8px; border-radius: 4px; font-size: 0.78rem;">
                                            +<?= htmlspecialchars($entry['overtime']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color: #64748b; font-size: 0.82rem;">00:00:00</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Remarks -->
                                <td style="padding: 12px 14px; font-size: 0.82rem; color: #94a3b8; max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    <?= htmlspecialchars($entry['remarks'] ?: '--') ?>
                                </td>

                                <!-- Actions -->
                                <td style="padding: 12px 14px; text-align: right; white-space: nowrap;">
                                    <button type="button" 
                                            class="btn btn-small btn-primary" 
                                            style="padding: 6px 12px; font-size: 0.8rem; border-radius: 6px; display: inline-flex; align-items: center; gap: 5px; cursor: pointer;"
                                            onclick='openEditAttendanceModal(<?= json_encode($entry, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'>
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>

                                    <?php if ($isAdmin): ?>
                                        <button type="button" 
                                                class="btn btn-small" 
                                                style="padding: 6px 10px; font-size: 0.8rem; border-radius: 6px; background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); margin-left: 6px; cursor: pointer;"
                                                title="Delete this record"
                                                onclick="deleteAttendanceRecord(<?= (int) $entry['id'] ?>, '<?= htmlspecialchars(addslashes($entry['name'])) ?>', '<?= htmlspecialchars($entry['date']) ?>')">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- ================= MODAL 1: EDIT ATTENDANCE MODAL ================= -->
<div id="editAttendanceModal" class="custom-modal-backdrop" style="display: none; padding: 12px; overflow-y: auto; align-items: center; justify-content: center;">
    <div class="custom-modal-content" style="max-width: 560px; max-height: 90vh; display: flex; flex-direction: column; background: #0f172a; border: 1px solid rgba(59, 130, 246, 0.5); border-radius: 14px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.85); overflow: hidden; margin: auto;">
        <!-- Modal Header -->
        <div style="background: linear-gradient(135deg, #1e293b, #0f172a); padding: 14px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); display: flex; justify-content: space-between; align-items: center; flex-shrink: 0;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 38px; height: 38px; border-radius: 8px; background: rgba(59, 130, 246, 0.2); color: #38bdf8; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                    <i class="fa-solid fa-user-pen"></i>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 1.15rem; color: #fff; font-weight: 700;">Edit Attendance</h3>
                    <small id="editModalSubhead" style="color: #94a3b8; font-size: 0.8rem;">Update status & timings</small>
                </div>
            </div>
            <button type="button" onclick="closeEditAttendanceModal()" style="background: transparent; border: none; color: #94a3b8; font-size: 1.25rem; cursor: pointer; padding: 4px;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Body Form -->
        <form id="editAttendanceForm" onsubmit="submitEditAttendanceForm(event)" style="padding: 16px 20px 18px; overflow-y: auto; flex: 1; min-height: 0; box-sizing: border-box;">
            <input type="hidden" id="editAttendanceId" name="id" value="">

            <!-- Employee Info Banner inside modal -->
            <div style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 8px; padding: 10px 14px; margin-bottom: 14px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <span style="font-size: 0.72rem; text-transform: uppercase; color: #94a3b8; font-weight: 700; display: block;">Employee</span>
                    <strong id="editModalEmpName" style="color: #fff; font-size: 0.95rem;">--</strong>
                </div>
                <div style="text-align: right;">
                    <span style="font-size: 0.72rem; text-transform: uppercase; color: #94a3b8; font-weight: 700; display: block;">Date</span>
                    <strong id="editModalDate" style="color: #38bdf8; font-size: 0.95rem;">--</strong>
                </div>
            </div>

            <!-- Quick Status Switcher Buttons -->
            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 6px;">
                    Attendance Status:
                </label>
                <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px;">
                    <button type="button" class="status-btn" onclick="setModalStatus('present')" data-status="present" style="padding: 8px 4px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; border: 1px solid rgba(16, 185, 129, 0.4); background: rgba(16, 185, 129, 0.15); color: #34d399; cursor: pointer;">Present</button>
                    <button type="button" class="status-btn" onclick="setModalStatus('late')" data-status="late" style="padding: 8px 4px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; border: 1px solid rgba(245, 158, 11, 0.4); background: rgba(245, 158, 11, 0.15); color: #fbbf24; cursor: pointer;">Late</button>
                    <button type="button" class="status-btn" onclick="setModalStatus('half_day')" data-status="half_day" style="padding: 8px 4px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; border: 1px solid rgba(168, 85, 247, 0.4); background: rgba(168, 85, 247, 0.15); color: #c084fc; cursor: pointer;">Half Day</button>
                    <button type="button" class="status-btn" onclick="setModalStatus('absent')" data-status="absent" style="padding: 8px 4px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; border: 1px solid rgba(239, 68, 68, 0.4); background: rgba(239, 68, 68, 0.15); color: #f87171; cursor: pointer;">Absent</button>
                    <button type="button" class="status-btn" onclick="setModalStatus('on_leave')" data-status="on_leave" style="padding: 8px 4px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; border: 1px solid rgba(6, 182, 212, 0.4); background: rgba(6, 182, 212, 0.15); color: #22d3ee; cursor: pointer;">Leave</button>
                </div>
                <input type="hidden" id="editModalStatusInput" name="status" value="present">
            </div>

            <!-- Timings Grid -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 5px;">
                        <i class="fa-solid fa-right-to-bracket" style="color: #34d399;"></i> Clock In Time:
                    </label>
                    <input type="time" id="editClockIn" name="clock_in" step="1" style="width: 100%; padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.95rem;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 5px;">
                        <i class="fa-solid fa-right-from-bracket" style="color: #60a5fa;"></i> Clock Out Time:
                    </label>
                    <input type="time" id="editClockOut" name="clock_out" step="1" style="width: 100%; padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.95rem;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 5px;">
                        <i class="fa-solid fa-mug-hot" style="color: #f59e0b;"></i> Break Time (HH:MM:SS):
                    </label>
                    <input type="text" id="editBreakTime" name="break_time" placeholder="01:00:00" style="width: 100%; padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.95rem;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 5px;">
                        <i class="fa-solid fa-business-time" style="color: #a855f7;"></i> Shift Name:
                    </label>
                    <input type="text" id="editShiftName" name="shift_name" placeholder="General" style="width: 100%; padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.95rem;">
                </div>
            </div>

            <!-- Overtime Approved Checkbox -->
            <div style="margin-bottom: 12px;">
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; color: #cbd5e1; font-size: 0.88rem;">
                    <input type="checkbox" id="editOvertimeApproved" name="overtime_approved" value="1" style="width: 18px; height: 18px; accent-color: #3b82f6;">
                    <span>Approve Overtime for this day</span>
                </label>
            </div>

            <!-- Remarks -->
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 5px;">
                    <i class="fa-solid fa-comment-dots" style="color: #94a3b8;"></i> Remarks / Reason for edit:
                </label>
                <textarea id="editRemarks" name="remarks" rows="2" placeholder="e.g. Corrected punch timing as per approval, manual entry by admin..." style="width: 100%; padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.9rem; resize: vertical;"></textarea>
            </div>

            <!-- Modal Footer Actions (Always Visible & Prominent) -->
            <div style="position: sticky; bottom: -18px; background: #0f172a; border-top: 1px solid rgba(255, 255, 255, 0.12); padding: 12px 0 6px 0; margin-top: 8px; display: flex; justify-content: flex-end; gap: 10px; z-index: 10;">
                <button type="button" class="btn btn-light" onclick="closeEditAttendanceModal()" style="padding: 10px 18px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" id="editSubmitBtn" class="btn btn-primary" style="padding: 10px 24px; border-radius: 8px; font-weight: 700; font-size: 0.95rem; background: linear-gradient(135deg, #0284c7, #2563eb); border: 1px solid #38bdf8; color: #fff; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.45); display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                    <i class="fa-solid fa-floppy-disk"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ================= MODAL 2: ADD MANUAL ATTENDANCE MODAL ================= -->
<div id="addAttendanceModal" class="custom-modal-backdrop" style="display: none; padding: 12px; overflow-y: auto; align-items: center; justify-content: center;">
    <div class="custom-modal-content" style="max-width: 560px; max-height: 90vh; display: flex; flex-direction: column; background: #0f172a; border: 1px solid rgba(16, 185, 129, 0.5); border-radius: 14px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.85); overflow: hidden; margin: auto;">
        <!-- Modal Header -->
        <div style="background: linear-gradient(135deg, #064e3b, #0f172a); padding: 14px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); display: flex; justify-content: space-between; align-items: center; flex-shrink: 0;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 38px; height: 38px; border-radius: 8px; background: rgba(16, 185, 129, 0.2); color: #34d399; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                    <i class="fa-solid fa-plus-circle"></i>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 1.15rem; color: #fff; font-weight: 700;">Add Manual Attendance</h3>
                    <small style="color: #6ee7b7; font-size: 0.8rem;">Create or punch missing attendance record</small>
                </div>
            </div>
            <button type="button" onclick="closeAddAttendanceModal()" style="background: transparent; border: none; color: #94a3b8; font-size: 1.25rem; cursor: pointer; padding: 4px;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Body Form -->
        <form id="addAttendanceForm" onsubmit="submitAddAttendanceForm(event)" style="padding: 16px 20px 18px; overflow-y: auto; flex: 1; min-height: 0; box-sizing: border-box;">
            <!-- Select Employee -->
            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 5px;">
                    <i class="fa-solid fa-user" style="color: #38bdf8;"></i> Select Employee: <span style="color: #ef4444;">*</span>
                </label>
                <select id="addUserId" name="user_id" required style="width: 100%; padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.95rem;">
                    <option value="">-- Choose Employee --</option>
                    <?php foreach ($employees as $emp): ?>
                        <option value="<?= (int) $emp['id'] ?>">
                            <?= htmlspecialchars($emp['name']) ?> (<?= htmlspecialchars($emp['employee_code'] ?? 'ID:' . $emp['id']) ?> - <?= htmlspecialchars($emp['department'] ?? 'General') ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Date & Status -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 5px;">
                        <i class="fa-solid fa-calendar-day" style="color: #38bdf8;"></i> Attendance Date: <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="date" id="addDate" name="date" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required style="width: 100%; padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.95rem;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 5px;">
                        <i class="fa-solid fa-tag" style="color: #10b981;"></i> Status:
                    </label>
                    <select id="addStatus" name="status" onchange="handleAddStatusChange(this.value)" style="width: 100%; padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.95rem;">
                        <option value="present" selected>Present</option>
                        <option value="late">Late</option>
                        <option value="half_day">Half Day</option>
                        <option value="absent">Absent</option>
                        <option value="on_leave">On Leave</option>
                    </select>
                </div>
            </div>

            <!-- Timings Grid -->
            <div id="addTimingsSection" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 5px;">
                        <i class="fa-solid fa-right-to-bracket" style="color: #34d399;"></i> Clock In Time:
                    </label>
                    <input type="time" id="addClockIn" name="clock_in" value="09:00:00" step="1" style="width: 100%; padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.95rem;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 5px;">
                        <i class="fa-solid fa-right-from-bracket" style="color: #60a5fa;"></i> Clock Out Time:
                    </label>
                    <input type="time" id="addClockOut" name="clock_out" value="18:00:00" step="1" style="width: 100%; padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.95rem;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 5px;">
                        <i class="fa-solid fa-mug-hot" style="color: #f59e0b;"></i> Break Time:
                    </label>
                    <input type="text" id="addBreakTime" name="break_time" value="01:00:00" placeholder="01:00:00" style="width: 100%; padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.95rem;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 5px;">
                        <i class="fa-solid fa-business-time" style="color: #a855f7;"></i> Shift Name:
                    </label>
                    <input type="text" id="addShiftName" name="shift_name" value="General" placeholder="General" style="width: 100%; padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.95rem;">
                </div>
            </div>

            <!-- Remarks -->
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 5px;">
                    <i class="fa-solid fa-comment-dots" style="color: #94a3b8;"></i> Remarks:
                </label>
                <textarea id="addRemarks" name="remarks" rows="2" placeholder="Manual entry added by Admin..." style="width: 100%; padding: 9px 12px; border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.9rem; resize: vertical;"></textarea>
            </div>

            <!-- Modal Footer Actions (Always Visible & Prominent) -->
            <div style="position: sticky; bottom: -18px; background: #0f172a; border-top: 1px solid rgba(255, 255, 255, 0.12); padding: 12px 0 6px 0; margin-top: 8px; display: flex; justify-content: flex-end; gap: 10px; z-index: 10;">
                <button type="button" class="btn btn-light" onclick="closeAddAttendanceModal()" style="padding: 10px 18px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" id="addSubmitBtn" class="btn btn-primary" style="background: linear-gradient(135deg, #10b981, #059669); border: 1px solid #34d399; padding: 10px 24px; border-radius: 8px; font-weight: 700; font-size: 0.95rem; color: #fff; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4); display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                    <i class="fa-solid fa-plus-circle"></i> Create Attendance Record
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ================= TOAST NOTIFICATION CONTAINER ================= -->
<div id="toastNotification" style="position: fixed; bottom: 24px; right: 24px; z-index: 99999; display: none; background: #1e293b; color: #fff; padding: 14px 20px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); border-left: 4px solid #10b981; font-size: 0.92rem; align-items: center; gap: 12px;">
    <i id="toastIcon" class="fa-solid fa-circle-check" style="color: #10b981; font-size: 1.2rem;"></i>
    <span id="toastMessage">Action completed successfully.</span>
</div>

<script>
const BASE_URL = <?= json_encode($basePath ?? '') ?>;

// --- Date Preset Quick Buttons ---
function setDatePreset(preset) {
    const fromInput = document.getElementById('filterFromDate');
    const toInput = document.getElementById('filterToDate');
    const now = new Date();

    const formatDate = (d) => {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${day}`;
    };

    if (preset === 'today') {
        const todayStr = formatDate(now);
        fromInput.value = todayStr;
        toInput.value = todayStr;
    } else if (preset === 'yesterday') {
        const yest = new Date();
        yest.setDate(yest.getDate() - 1);
        const yestStr = formatDate(yest);
        fromInput.value = yestStr;
        toInput.value = yestStr;
    } else if (preset === 'this_week') {
        const first = new Date(now.setDate(now.getDate() - now.getDay()));
        const last = new Date();
        fromInput.value = formatDate(first);
        toInput.value = formatDate(last);
    } else if (preset === 'this_month') {
        const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
        fromInput.value = formatDate(firstDay);
        toInput.value = formatDate(new Date());
    }

    document.getElementById('attendanceFilterForm').submit();
}

// --- Toast Notification ---
function showToast(message, isError = false) {
    const toast = document.getElementById('toastNotification');
    const msg = document.getElementById('toastMessage');
    const icon = document.getElementById('toastIcon');

    msg.textContent = message;
    if (isError) {
        toast.style.borderLeftColor = '#ef4444';
        icon.className = 'fa-solid fa-circle-exclamation';
        icon.style.color = '#ef4444';
    } else {
        toast.style.borderLeftColor = '#10b981';
        icon.className = 'fa-solid fa-circle-check';
        icon.style.color = '#10b981';
    }

    toast.style.display = 'flex';
    setTimeout(() => {
        toast.style.display = 'none';
    }, 3500);
}

// --- Edit Modal Handlers ---
function openEditAttendanceModal(entry) {
    if (!entry) return;

    document.getElementById('editAttendanceId').value = entry.id || '';
    document.getElementById('editModalEmpName').textContent = entry.name || 'Unknown Employee';
    document.getElementById('editModalDate').textContent = entry.date || '';
    document.getElementById('editClockIn').value = entry.clock_in ? entry.clock_in.substring(0, 8) : '';
    document.getElementById('editClockOut').value = entry.clock_out ? entry.clock_out.substring(0, 8) : '';
    document.getElementById('editBreakTime').value = entry.break_time || '01:00:00';
    document.getElementById('editShiftName').value = entry.shift_name || 'General';
    document.getElementById('editOvertimeApproved').checked = !!entry.overtime_approved;
    document.getElementById('editRemarks').value = entry.remarks || '';

    setModalStatus(entry.status || 'present');
    document.getElementById('editAttendanceModal').style.display = 'flex';
}

function closeEditAttendanceModal() {
    document.getElementById('editAttendanceModal').style.display = 'none';
}

function setModalStatus(status) {
    document.getElementById('editModalStatusInput').value = status;
    const buttons = document.querySelectorAll('#editAttendanceModal .status-btn');
    buttons.forEach(btn => {
        if (btn.getAttribute('data-status') === status) {
            btn.style.boxShadow = '0 0 0 2px #fff';
            btn.style.transform = 'scale(1.05)';
        } else {
            btn.style.boxShadow = 'none';
            btn.style.transform = 'scale(1)';
        }
    });

    const clockInInput = document.getElementById('editClockIn');
    const clockOutInput = document.getElementById('editClockOut');
    if (status === 'absent' || status === 'on_leave') {
        clockInInput.value = '';
        clockOutInput.value = '';
    } else if (status === 'present' || status === 'late') {
        if (!clockInInput.value) clockInInput.value = '09:00:00';
        if (!clockOutInput.value) clockOutInput.value = '18:00:00';
    }
}

// --- Submit Edit Attendance Form ---
async function submitEditAttendanceForm(event) {
    event.preventDefault();
    const btn = document.getElementById('editSubmitBtn');
    const origText = btn.innerHTML;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';
    btn.disabled = true;

    try {
        const id = document.getElementById('editAttendanceId').value;
        if (!id) {
            throw new Error('Attendance ID missing.');
        }
        const form = document.getElementById('editAttendanceForm');
        const formData = new FormData(form);
        const payload = {};
        formData.forEach((val, key) => { payload[key] = val; });
        if (!payload.overtime_approved) payload.overtime_approved = 0;

        const response = await fetch(`${BASE_URL}/api/attendance/${id}/update`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const data = await response.json();
        if (!response.ok || data.success === false) {
            throw new Error(data.message || 'Failed to update attendance');
        }

        showToast('Attendance updated successfully! Reloading...');
        closeEditAttendanceModal();
        setTimeout(() => {
            window.location.reload();
        }, 800);
    } catch (err) {
        showToast(err.message, true);
        btn.innerHTML = origText;
        btn.disabled = false;
    }
}

// --- Add Manual Modal Handlers ---
function openAddAttendanceModal() {
    document.getElementById('addAttendanceForm').reset();
    document.getElementById('addDate').value = new Date().toISOString().split('T')[0];
    document.getElementById('addAttendanceModal').style.display = 'flex';
}

function closeAddAttendanceModal() {
    document.getElementById('addAttendanceModal').style.display = 'none';
}

function handleAddStatusChange(status) {
    const inInput = document.getElementById('addClockIn');
    const outInput = document.getElementById('addClockOut');
    if (status === 'absent' || status === 'on_leave') {
        inInput.value = '';
        outInput.value = '';
    } else {
        if (!inInput.value) inInput.value = '09:00:00';
        if (!outInput.value) outInput.value = '18:00:00';
    }
}

async function submitAddAttendanceForm(event) {
    event.preventDefault();
    const btn = document.getElementById('addSubmitBtn');
    const origText = btn.innerHTML;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Creating...';
    btn.disabled = true;

    try {
        const form = document.getElementById('addAttendanceForm');
        const formData = new FormData(form);
        const payload = {};
        formData.forEach((val, key) => { payload[key] = val; });

        const response = await fetch(`${BASE_URL}/api/attendance/create`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const data = await response.json();
        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Failed to create attendance record');
        }

        showToast('Manual attendance record added successfully! Reloading...');
        closeAddAttendanceModal();
        setTimeout(() => {
            window.location.reload();
        }, 800);
    } catch (err) {
        showToast(err.message, true);
        btn.innerHTML = origText;
        btn.disabled = false;
    }
}

// --- Delete Attendance Handler ---
async function deleteAttendanceRecord(id, empName, date) {
    if (!confirm(`Are you sure you want to delete attendance record for ${empName} on ${date}? This cannot be undone.`)) {
        return;
    }

    try {
        const response = await fetch(`${BASE_URL}/api/attendance/${id}/delete`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({})
        });

        const data = await response.json();
        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Failed to delete record');
        }

        showToast('Attendance record deleted.');
        const row = document.getElementById(`attendance-row-${id}`);
        if (row) {
            row.style.transition = 'all 0.3s ease';
            row.style.opacity = '0';
            row.style.transform = 'scale(0.9)';
            setTimeout(() => row.remove(), 300);
        } else {
            window.location.reload();
        }
    } catch (err) {
        showToast(err.message, true);
    }
}

// Close modals when clicking outside modal content
window.addEventListener('click', function(e) {
    const editModal = document.getElementById('editAttendanceModal');
    const addModal = document.getElementById('addAttendanceModal');
    if (e.target === editModal) closeEditAttendanceModal();
    if (e.target === addModal) closeAddAttendanceModal();
});
</script>
