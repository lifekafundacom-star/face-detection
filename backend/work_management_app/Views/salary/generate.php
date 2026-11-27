<?php
// backend/work_management_app/Views/salary/generate.php

$month = $month ?? date('Y-m');
$filters = $filters ?? [];
$paymentStatus = $paymentStatus ?? ($filters['payment_status'] ?? '');
$ruleFilter = $ruleFilter ?? ($filters['rule'] ?? '');
$salaryData = $salaryData ?? [];
$employees = $salaryData['employees'] ?? [];
$summary = $salaryData['summary'] ?? [];
$employeeOptions = $employeeOptions ?? [];
$empQuery = $empQuery ?? '';
$selectedUserId = (int) ($selectedUserId ?? 0);
$totalDaysInMonth = $salaryData['total_days_in_month'] ?? (int) date('t', strtotime($month . '-01'));
$monthLabel = $salaryData['month_label'] ?? date('F Y', strtotime($month . '-01'));
$isCurrentMonth = !empty($salaryData['is_current_month']) || ($month === date('Y-m'));
$daysElapsed = (int) ($salaryData['days_elapsed'] ?? ($isCurrentMonth ? min($totalDaysInMonth, (int) date('j')) : $totalDaysInMonth));
$asOfDate = $salaryData['as_of_date'] ?? date('Y-m-d');

$ruleCounts = $summary['rule_counts'] ?? [
    'rule_1' => 0,
    'rule_2' => 0,
    'rule_3' => 0,
    'rule_4' => 0,
    'rule_5' => 0,
];

// Helper to build URL preserving filters
$buildSalaryUrl = function(array $changes = []) use ($month, $empQuery, $selectedUserId, $paymentStatus, $ruleFilter) {
    $params = [
        'month' => $month,
    ];
    if (!empty($empQuery)) $params['emp_query'] = $empQuery;
    if ($selectedUserId > 0) $params['user_id'] = $selectedUserId;
    if (!empty($paymentStatus)) $params['payment_status'] = $paymentStatus;
    if (!empty($ruleFilter)) $params['rule'] = $ruleFilter;

    foreach ($changes as $k => $v) {
        if ($v === null || $v === '') {
            unset($params[$k]);
        } else {
            $params[$k] = $v;
        }
    }
    return '?' . http_build_query($params);
};

$rulesConfig = [
    'rule_1' => [
        'code' => 'rule_1',
        'title' => 'Rule 1: 0 Absent',
        'deduction' => '0 Cut (Full Salary)',
        'desc' => 'Koi salary deduction nahi',
        'color' => '#10b981',
        'bg' => 'rgba(16, 185, 129, 0.1)',
        'border' => 'rgba(16, 185, 129, 0.35)',
        'active_bg' => 'rgba(16, 185, 129, 0.22)',
        'active_border' => '#10b981',
        'icon' => 'fa-circle-check',
        'count' => (int) ($ruleCounts['rule_1'] ?? 0),
    ],
    'rule_2' => [
        'code' => 'rule_2',
        'title' => 'Rule 2: 1-2 Days Absent',
        'deduction' => '1 ya 2 Days Cut',
        'desc' => 'Sirf absent days ka cut',
        'color' => '#38bdf8',
        'bg' => 'rgba(56, 189, 248, 0.1)',
        'border' => 'rgba(56, 189, 248, 0.35)',
        'active_bg' => 'rgba(56, 189, 248, 0.22)',
        'active_border' => '#38bdf8',
        'icon' => 'fa-calendar-minus',
        'count' => (int) ($ruleCounts['rule_2'] ?? 0),
    ],
    'rule_3' => [
        'code' => 'rule_3',
        'title' => 'Rule 3: 3 Days Absent',
        'deduction' => '5 Days Cut (3 + 2 Sun)',
        'desc' => '3 absent + 2 Sunday penalty',
        'color' => '#f59e0b',
        'bg' => 'rgba(245, 158, 11, 0.1)',
        'border' => 'rgba(245, 158, 11, 0.35)',
        'active_bg' => 'rgba(245, 158, 11, 0.22)',
        'active_border' => '#f59e0b',
        'icon' => 'fa-triangle-exclamation',
        'count' => (int) ($ruleCounts['rule_3'] ?? 0),
    ],
    'rule_4' => [
        'code' => 'rule_4',
        'title' => 'Rule 4: 4 Days Absent',
        'deduction' => '8 Days Cut (4 + 4 Sun)',
        'desc' => '4 absent + 4 Sunday penalty',
        'color' => '#ef4444',
        'bg' => 'rgba(239, 68, 68, 0.1)',
        'border' => 'rgba(239, 68, 68, 0.35)',
        'active_bg' => 'rgba(239, 68, 68, 0.22)',
        'active_border' => '#ef4444',
        'icon' => 'fa-circle-xmark',
        'count' => (int) ($ruleCounts['rule_4'] ?? 0),
    ],
    'rule_5' => [
        'code' => 'rule_5',
        'title' => 'Rule 5: > 4 Days Absent',
        'deduction' => '(N + 4) Days Cut',
        'desc' => 'N absent + 4 Sunday penalty',
        'color' => '#d946ef',
        'bg' => 'rgba(217, 70, 239, 0.1)',
        'border' => 'rgba(217, 70, 239, 0.35)',
        'active_bg' => 'rgba(217, 70, 239, 0.22)',
        'active_border' => '#d946ef',
        'icon' => 'fa-ban',
        'count' => (int) ($ruleCounts['rule_5'] ?? 0),
    ],
];
?>

<!-- 1. Top Section & Action Bar -->
<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 20px;">
    <div>
        <p class="eyebrow" style="color: #38bdf8;"><i class="fa-solid fa-money-check-dollar"></i> Payroll & Compensation</p>
        <h1 style="margin: 0; font-size: 1.6rem; color: #fff;">Salary Generation (Attendance Based)</h1>
        <p style="color: var(--text-muted); font-size: 0.88rem; margin-top: 4px;">
            Attendance ke mutabiq automatic salary calculation aur absence + Sunday deduction.
        </p>
    </div>

    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <a href="<?= htmlspecialchars(($basePath ?? '') . '/reports/attendance') ?>" class="btn btn-outline btn-small" style="display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa-solid fa-clipboard-user"></i> View Attendance Report
        </a>
        <?php if (count($employees) === 1): ?>
            <button class="btn btn-primary btn-small" type="button" onclick="printEmployeeSlip(<?= htmlspecialchars(json_encode($employees[0])) ?>, '<?= htmlspecialchars(addslashes($monthLabel)) ?>')">
                <i class="fa-solid fa-print"></i> Print Salary Slip
            </button>
        <?php else: ?>
            <button class="btn btn-light btn-small" type="button" onclick="window.print()">
                <i class="fa-solid fa-print"></i> Print Payroll
            </button>
        <?php endif; ?>
        <button class="btn btn-primary btn-small" type="button" onclick="exportSalaryToCSV()">
            <i class="fa-solid fa-file-csv"></i> Export CSV
        </button>
    </div>
</div>

<!-- 2. Attendance Deduction Policy Rules Banner -->
<section class="panel" style="margin-bottom: 22px; background: linear-gradient(135deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.95)); border: 1px solid rgba(56, 189, 248, 0.3); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 12px; border-bottom: 1px solid rgba(255,255,255,0.08); padding-bottom: 10px;">
        <div>
            <h3 style="margin: 0; font-size: 1.05rem; color: #38bdf8; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-scale-balanced"></i> Attendance Salary Deduction Rules (Policy)
            </h3>
            <span style="font-size: 0.78rem; color: #94a3b8; margin-top: 2px; display: block;">
                Kisi bhi rule card ya sankhya par click karein aur niche sirf usi rule ke employees ki list dekhein.
            </span>
        </div>
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <?php if (!empty($ruleFilter)): ?>
                <a href="<?= $buildSalaryUrl(['rule' => null]) ?>#salaryReportTablePanel" class="btn btn-small btn-light" style="font-size: 0.75rem; padding: 4px 10px; border-radius: 6px; display: inline-flex; align-items: center; gap: 5px;">
                    <i class="fa-solid fa-rotate-left"></i> Show All Rules (Clear Filter)
                </a>
            <?php endif; ?>
            <span style="font-size: 0.8rem; color: var(--text-muted);">
                Active Month: <strong style="color: #fff;"><?= htmlspecialchars($monthLabel) ?></strong> 
                <?php if ($isCurrentMonth): ?>
                    (<strong><?= $daysElapsed ?></strong> of <?= $totalDaysInMonth ?> Days Elapsed &bull; As of <?= date('d M Y') ?>)
                <?php else: ?>
                    (<?= $totalDaysInMonth ?> Days)
                <?php endif; ?>
            </span>
        </div>
    </div>

    <!-- 5 Rule Visual Clickable Cards with Employee Count -->
    <div class="rules-filter-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px;">
        <?php foreach ($rulesConfig as $rcCode => $rc): ?>
            <?php
                $isActive = ($ruleFilter === $rcCode);
                $toggleUrl = $isActive
                    ? $buildSalaryUrl(['rule' => null]) . '#salaryReportTablePanel'
                    : $buildSalaryUrl(['rule' => $rcCode]) . '#salaryReportTablePanel';
            ?>
            <div class="rule-filter-card <?= $isActive ? 'is-active' : '' ?>"
                 data-rule="<?= $rcCode ?>"
                 onclick="handleRuleCardClick('<?= $rcCode ?>', '<?= htmlspecialchars($toggleUrl) ?>')"
                 title="<?= $isActive ? 'Click to show all employees' : 'Click to view ' . $rc['count'] . ' employee(s) for ' . htmlspecialchars($rc['title']) ?>"
                 style="background: <?= $isActive ? $rc['active_bg'] : $rc['bg'] ?>;
                        border: <?= $isActive ? '2px solid ' . $rc['active_border'] : '1px solid ' . $rc['border'] ?>;
                        border-radius: 10px;
                        padding: 12px 14px;
                        cursor: pointer;
                        position: relative;
                        transition: all 0.22s ease-in-out;">
                
                <?php if ($isActive): ?>
                    <span class="rule-active-indicator" style="position: absolute; top: -9px; right: 10px; background: <?= $rc['color'] ?>; color: #0f172a; font-size: 0.65rem; font-weight: 800; padding: 2px 8px; border-radius: 10px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 2px 6px rgba(0,0,0,0.5);">
                        ✓ ACTIVE FILTER
                    </span>
                <?php endif; ?>

                <div style="font-size: 0.76rem; text-transform: uppercase; color: <?= $rc['color'] ?>; font-weight: 700; display: flex; align-items: center; justify-content: space-between;">
                    <span><i class="fa-solid <?= $rc['icon'] ?>" style="margin-right: 5px;"></i><?= htmlspecialchars($rc['title']) ?></span>
                </div>

                <div style="font-size: 0.95rem; font-weight: 700; color: #fff; margin-top: 4px;">
                    <?= htmlspecialchars($rc['deduction']) ?>
                </div>
                <small style="color: #94a3b8; font-size: 0.75rem; display: block; margin-top: 2px;">
                    <?= htmlspecialchars($rc['desc']) ?>
                </small>

                <!-- Count Badge (Selected Month Employee Count) -->
                <div style="margin-top: 10px; padding-top: 8px; border-top: 1px dashed rgba(255,255,255,0.12); display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 0.72rem; color: #cbd5e1; text-transform: uppercase; font-weight: 600;">
                        Is Month Ke Emp:
                    </span>
                    <span class="rule-count-pill" style="background: <?= $isActive ? $rc['color'] : 'rgba(255,255,255,0.08)' ?>; color: <?= $isActive ? '#0f172a' : '#fff' ?>; border: 1px solid <?= $rc['color'] ?>; font-size: 0.85rem; font-weight: 800; padding: 3px 10px; border-radius: 14px; display: inline-flex; align-items: center; gap: 5px;">
                        <i class="fa-solid fa-users" style="font-size: 0.72rem;"></i>
                        <span class="rule-count-number"><?= $rc['count'] ?></span>
                    </span>
                </div>
                <div class="rule-card-action-hint" style="font-size: 0.7rem; color: <?= $rc['color'] ?>; text-align: right; margin-top: 5px; font-weight: 600;">
                    <?= $isActive ? 'Show all employees &times;' : ('View ' . $rc['count'] . ' employees ↓') ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- 3. Month & Search Filter Form -->
<section class="panel filter-panel" style="margin-bottom: 22px;">
    <form id="salaryFilterForm" method="GET" action="" style="display: flex; gap: 14px; flex-wrap: wrap; align-items: flex-end;">
        <input type="hidden" id="hiddenUserId" name="user_id" value="<?= $selectedUserId ?>">
        <input type="hidden" id="hiddenRule" name="rule" value="<?= htmlspecialchars($ruleFilter) ?>">

        <!-- Month Picker -->
        <div style="flex: 1; min-width: 180px;">
            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 6px;">
                <i class="fa-regular fa-calendar-days" style="color: #38bdf8;"></i> Select Month / Year:
            </label>
            <input type="month" name="month" value="<?= htmlspecialchars($month) ?>" onchange="this.form.submit()"
                   style="width: 100%; padding: 11px 14px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.15); background: rgba(15, 23, 42, 0.8); color: #fff; font-size: 0.95rem;">
        </div>

        <!-- Employee Live Search Text Box -->
        <div style="flex: 2; min-width: 240px; position: relative;">
            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 6px;">
                <i class="fa-solid fa-user-tag" style="color: #38bdf8;"></i> Search Employee (Name ya ID):
            </label>
            <div style="position: relative;">
                <input type="text" id="empSalaryQueryInput" name="emp_query" 
                       value="<?= htmlspecialchars($empQuery) ?>" 
                       placeholder="Type name ya ID (live suggestion niche aayega)..." 
                       autocomplete="off"
                       style="width: 100%; padding: 11px 14px 11px 40px; border-radius: 8px; border: 1px solid rgba(56, 189, 248, 0.4); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.95rem;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #38bdf8; font-size: 0.95rem;"></i>
            </div>
            <!-- Live Suggestions Dropdown List -->
            <div id="salaryEmpSuggestionsList" class="emp-suggestions-dropdown" style="display: none;"></div>
        </div>

        <!-- Payment Status Filter (Paid vs Unpaid) -->
        <div style="flex: 1; min-width: 170px;">
            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #cbd5e1; margin-bottom: 6px;">
                <i class="fa-solid fa-wallet" style="color: #38bdf8;"></i> Payment Status:
            </label>
            <select name="payment_status" id="salaryPaymentStatusSelect" onchange="this.form.submit()"
                    style="width: 100%; padding: 11px 14px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.15); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.92rem; cursor: pointer;">
                <option value="" <?= empty($paymentStatus) ? 'selected' : '' ?>>All (Paid & Unpaid)</option>
                <option value="paid" <?= $paymentStatus === 'paid' ? 'selected' : '' ?>>✓ Paid (Disbursed)</option>
                <option value="unpaid" <?= $paymentStatus === 'unpaid' ? 'selected' : '' ?>>⏳ Unpaid (Pending)</option>
            </select>
        </div>

        <!-- Submit & Quick Buttons -->
        <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
            <button type="submit" class="btn btn-primary" style="padding: 11px 20px; font-weight: 700; border-radius: 8px;">
                <i class="fa-solid fa-calculator"></i> Calculate
            </button>
            <?php if (!empty($empQuery) || $selectedUserId > 0 || !empty($paymentStatus)): ?>
                <a href="?month=<?= htmlspecialchars($month) ?>" class="btn btn-light" style="padding: 11px 16px; border-radius: 8px;" title="Reset all filters">
                    <i class="fa-solid fa-rotate-left"></i> Reset Filter
                </a>
            <?php endif; ?>
        </div>
    </form>

    <?php
        $baseQuery = '?month=' . urlencode($month);
        if (!empty($empQuery)) $baseQuery .= '&emp_query=' . urlencode($empQuery);
        if ($selectedUserId > 0) $baseQuery .= '&user_id=' . $selectedUserId;
    ?>
    <!-- Quick Presets Row: Months & Status Filter Pills -->
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 14px; margin-top: 14px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.06); flex-wrap: wrap;">
        <!-- Quick Month Presets -->
        <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
            <span style="font-size: 0.78rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase;">Quick Months:</span>
            <a href="?month=2026-11<?= !empty($paymentStatus) ? '&payment_status=' . urlencode($paymentStatus) : '' ?>" class="btn btn-small <?= $month === '2026-11' ? 'btn-accent' : 'btn-light' ?>" style="font-size: 0.78rem; padding: 4px 12px; border-radius: 16px;">
                November 2026
            </a>
            <a href="?month=2026-10<?= !empty($paymentStatus) ? '&payment_status=' . urlencode($paymentStatus) : '' ?>" class="btn btn-small <?= $month === '2026-10' ? 'btn-accent' : 'btn-light' ?>" style="font-size: 0.78rem; padding: 4px 12px; border-radius: 16px;">
                October 2026
            </a>
            <a href="?month=2026-06<?= !empty($paymentStatus) ? '&payment_status=' . urlencode($paymentStatus) : '' ?>" class="btn btn-small <?= $month === '2026-06' ? 'btn-accent' : 'btn-light' ?>" style="font-size: 0.78rem; padding: 4px 12px; border-radius: 16px;">
                June 2026
            </a>
        </div>

        <!-- Quick Status Filter Pills -->
        <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
            <span style="font-size: 0.78rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase;"><i class="fa-solid fa-filter" style="color: #38bdf8;"></i> Filter Status:</span>
            <a href="<?= $baseQuery ?>" class="btn btn-small <?= empty($paymentStatus) ? 'btn-accent' : 'btn-light' ?>" style="font-size: 0.78rem; padding: 4px 12px; border-radius: 16px;">
                All (<?= (int) ($summary['total_employees'] ?? 0) ?>)
            </a>
            <a href="<?= $baseQuery ?>&payment_status=paid" class="btn btn-small <?= $paymentStatus === 'paid' ? 'btn-accent' : 'btn-light' ?>" style="font-size: 0.78rem; padding: 4px 12px; border-radius: 16px; <?= $paymentStatus === 'paid' ? 'background: #059669; border-color: #059669; color: #fff;' : '' ?>">
                <i class="fa-solid fa-circle-check" style="color: #10b981;"></i> Paid (<?= (int) ($summary['total_paid_count'] ?? 0) ?>)
            </a>
            <a href="<?= $baseQuery ?>&payment_status=unpaid" class="btn btn-small <?= $paymentStatus === 'unpaid' ? 'btn-accent' : 'btn-light' ?>" style="font-size: 0.78rem; padding: 4px 12px; border-radius: 16px; <?= $paymentStatus === 'unpaid' ? 'background: #d97706; border-color: #d97706; color: #fff;' : '' ?>">
                <i class="fa-solid fa-clock" style="color: #f59e0b;"></i> Unpaid (<?= (int) ($summary['total_unpaid_count'] ?? 0) ?>)
            </a>
        </div>
    </div>
</section>

<!-- 4. Payroll Summary Cards -->
<section class="stats-grid" style="margin-bottom: 22px;">
    <article class="stat-card">
        <span>Total Employees</span>
        <strong style="color: #60a5fa;"><?= (int) ($summary['total_employees'] ?? 0) ?></strong>
        <small>Processed for <?= htmlspecialchars($monthLabel) ?></small>
    </article>
    <article class="stat-card">
        <span>Gross Base Payroll</span>
        <strong style="color: #cbd5e1;">₹<?= number_format((float) ($summary['total_base_payroll'] ?? 0), 2) ?></strong>
        <small>Total standard salaries</small>
    </article>
    <article class="stat-card" style="border-left: 4px solid #ef4444;">
        <span>Total Deductions</span>
        <strong style="color: #ef4444;">-₹<?= number_format((float) ($summary['total_deduction_payroll'] ?? 0), 2) ?></strong>
        <small><?= (int) ($summary['total_cut_days'] ?? 0) ?> cut days • Late Penalty: ₹<?= number_format((float) ($summary['total_late_penalty'] ?? 0), 2) ?></small>
    </article>
    <article class="stat-card" style="border-left: 4px solid #10b981;">
        <span>Net Payable Payroll</span>
        <strong style="color: #10b981;">₹<?= number_format((float) ($summary['total_net_payroll'] ?? 0), 2) ?></strong>
        <small>Final disbursable salary</small>
    </article>
    <a href="<?= $baseQuery ?>&payment_status=paid" class="stat-card" style="border-left: 4px solid #059669; text-decoration: none; cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
        <span style="display: flex; justify-content: space-between; align-items: center;">
            <span>Paid Salaries</span>
            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.75rem; color: #34d399;"></i>
        </span>
        <strong style="color: #34d399;">₹<?= number_format((float) ($summary['total_paid_amount'] ?? 0), 2) ?></strong>
        <small><?= (int) ($summary['total_paid_count'] ?? 0) ?> Disbursed / Paid &bull; Click to filter</small>
    </a>
    <a href="<?= $baseQuery ?>&payment_status=unpaid" class="stat-card" style="border-left: 4px solid #f59e0b; text-decoration: none; cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
        <span style="display: flex; justify-content: space-between; align-items: center;">
            <span>Pending Payroll</span>
            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.75rem; color: #fbbf24;"></i>
        </span>
        <strong style="color: #fbbf24;">₹<?= number_format((float) ($summary['total_pending_amount'] ?? 0), 2) ?></strong>
        <small><?= (int) ($summary['total_unpaid_count'] ?? 0) ?> Unpaid / Pending &bull; Click to filter</small>
    </a>
</section>

<!-- 5. Detailed Salary Generation Table -->
<style>
    #salaryReportTablePanel {
        max-width: 100%;
        min-width: 0;
        overflow: hidden;
        box-sizing: border-box;
        padding: 18px 16px;
    }
    #salaryReportTablePanel .panel-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 10px;
    }
    #salaryReportTablePanel .table-wrap {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    #salaryRegisterTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.78rem;
    }
    #salaryRegisterTable th {
        padding: 8px 5px;
        font-size: 0.68rem;
        white-space: nowrap;
        letter-spacing: 0.2px;
    }
    #salaryRegisterTable td {
        padding: 8px 5px;
        vertical-align: middle;
    }
    #salaryRegisterTable .badge {
        white-space: nowrap;
        font-size: 0.74rem !important;
        padding: 3px 6px !important;
    }
    #salaryRegisterTable td .btn-small,
    #salaryRegisterTable td .btn {
        padding: 4px 7px !important;
        font-size: 0.72rem !important;
        white-space: nowrap;
    }
</style>
<section class="panel" id="salaryReportTablePanel">
    <div class="panel-head" style="margin-bottom: 15px;">
        <div>
            <p class="eyebrow">Calculated Statements</p>
            <h2 style="font-size: 1.25rem; margin: 0; color: #fff; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span id="salaryTableTitleText">Employee Salary Register (<span id="salaryVisibleEmpCount"><?= count($employees) ?></span> Employees)</span>
                <?php if ($paymentStatus === 'paid'): ?>
                    <span style="font-size: 0.75rem; padding: 3px 10px; border-radius: 12px; background: rgba(16, 185, 129, 0.15); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.4); font-weight: 700; display: inline-flex; align-items: center;">
                        <i class="fa-solid fa-circle-check" style="margin-right: 5px;"></i> Showing Paid Only
                        <a href="<?= $baseQuery ?>" style="color: #10b981; margin-left: 6px; text-decoration: none; font-weight: 800;" title="Clear filter">&times;</a>
                    </span>
                <?php elseif ($paymentStatus === 'unpaid'): ?>
                    <span style="font-size: 0.75rem; padding: 3px 10px; border-radius: 12px; background: rgba(245, 158, 11, 0.15); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.4); font-weight: 700; display: inline-flex; align-items: center;">
                        <i class="fa-solid fa-clock" style="margin-right: 5px;"></i> Showing Unpaid Only
                        <a href="<?= $baseQuery ?>" style="color: #f59e0b; margin-left: 6px; text-decoration: none; font-weight: 800;" title="Clear filter">&times;</a>
                    </span>
                <?php endif; ?>

                <?php if (!empty($ruleFilter) && isset($rulesConfig[$ruleFilter])): ?>
                    <?php $actRule = $rulesConfig[$ruleFilter]; ?>
                    <span id="activeRuleFilterBadge" style="font-size: 0.76rem; padding: 3px 10px; border-radius: 12px; background: <?= $actRule['bg'] ?>; color: <?= $actRule['color'] ?>; border: 1px solid <?= $actRule['border'] ?>; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-filter"></i> Rule: <?= htmlspecialchars($actRule['title']) ?> (<?= count($employees) ?> Emp)
                        <a href="<?= $buildSalaryUrl(['rule' => null]) ?>#salaryReportTablePanel" style="color: <?= $actRule['color'] ?>; margin-left: 6px; text-decoration: none; font-weight: 900; font-size: 0.95rem;" title="Clear Rule Filter">&times;</a>
                    </span>
                <?php endif; ?>
            </h2>
        </div>
        <div style="font-size: 0.82rem; color: var(--text-muted);">
            <i class="fa-solid fa-circle-info" style="color: #38bdf8;"></i> Month Days (<?= $totalDaysInMonth ?>) = <strong>Present Days + Absent Days</strong> | Per day salary = <code>Base Salary ÷ <?= $totalDaysInMonth ?> Days</code>
        </div>
    </div>

    <div class="table-wrap">
        <table id="salaryRegisterTable">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Base</th>
                    <th>Month</th>
                    <th>Present</th>
                    <th>Absent</th>
                    <th>Sun Cut</th>
                    <th>Total Cut</th>
                    <th>Payable</th>
                    <th>Rate/Day</th>
                    <th>Late Cut</th>
                    <th title="Total Deduction = Absent Cut + Sunday Cut + Late Penalty">Total Deduction</th>
                    <th>Net Salary</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr id="noClientRuleFilterRow" style="display: none;">
                    <td colspan="14" style="text-align: center; color: var(--text-muted); padding: 35px 0;">
                        <i class="fa-solid fa-filter-circle-xmark" style="font-size: 2rem; color: #f59e0b; display: block; margin-bottom: 8px;"></i>
                        Is rule ke antargat is month me koi employee nahi mila.
                        <div style="margin-top: 10px;">
                            <a href="<?= $buildSalaryUrl(['rule' => null]) ?>#salaryReportTablePanel" class="btn btn-small btn-light" style="border-radius: 6px; font-style: normal;">
                                <i class="fa-solid fa-rotate-left"></i> Show All Employees
                            </a>
                        </div>
                    </td>
                </tr>
                <?php if (empty($employees)): ?>
                    <tr>
                        <td colspan="14" style="text-align: center; color: var(--text-muted); padding: 40px 0; font-style: italic;">
                            <i class="fa-solid fa-magnifying-glass" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            <?php if (!empty($ruleFilter)): ?>
                                Is rule ke antargat is month me koi employee nahi mila.
                            <?php elseif ($paymentStatus === 'paid'): ?>
                                Is month me abhi tak koi <strong>Paid</strong> record nahi mila.
                            <?php elseif ($paymentStatus === 'unpaid'): ?>
                                Sabhi employees ka salary payment complete ho gaya hai! Koi <strong>Unpaid</strong> record nahi hai.
                            <?php else: ?>
                                Koi employee match nahi hua ya is month ka data uplabdh nahi hai.
                            <?php endif; ?>
                            <div style="margin-top: 10px;">
                                <a href="?month=<?= htmlspecialchars($month) ?>" class="btn btn-small btn-light" style="border-radius: 6px; font-style: normal;">
                                    <i class="fa-solid fa-rotate-left"></i> Clear All Filters
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($employees as $row): ?>
                        <?php
                            $hasCut = ($row['total_cut_days'] > 0);
                            $badgeCutColor = '#10b981';
                            if ($row['weekday_absents'] >= 4) {
                                $badgeCutColor = '#ef4444';
                            } elseif ($row['weekday_absents'] === 3) {
                                $badgeCutColor = '#f59e0b';
                            } elseif ($row['weekday_absents'] > 0) {
                                $badgeCutColor = '#38bdf8';
                            }
                            $isRowPaid = (($row['payment_status'] ?? 'unpaid') === 'paid');
                            $empRuleCode = $row['rule_code'] ?? 'rule_1';
                            $empRuleCfg = $rulesConfig[$empRuleCode] ?? $rulesConfig['rule_1'];
                        ?>
                        <tr class="salary-employee-row" data-rule-row="<?= htmlspecialchars($empRuleCode) ?>" style="<?= $hasCut ? 'background: rgba(255, 255, 255, 0.015);' : 'background: rgba(16, 185, 129, 0.03);' ?>">
                            <!-- Employee Info & Rule Pill -->
                            <td>
                                <div>
                                    <strong style="color: #fff; font-size: 0.95rem; display: block;"><?= htmlspecialchars($row['name']) ?></strong>
                                    <small style="color: var(--text-muted); font-size: 0.78rem;">
                                        <?= htmlspecialchars($row['employee_code']) ?> • <?= htmlspecialchars($row['department']) ?>
                                    </small>
                                    <div style="margin-top: 4px; display: flex; flex-wrap: wrap; gap: 4px;">
                                        <span class="badge" title="<?= htmlspecialchars($row['rule_title'] ?? '') ?>" style="background: <?= $empRuleCfg['bg'] ?>; color: <?= $empRuleCfg['color'] ?>; border: 1px solid <?= $empRuleCfg['border'] ?>; font-size: 0.68rem; font-weight: 700; padding: 2px 7px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;">
                                            <i class="fa-solid <?= $empRuleCfg['icon'] ?>" style="font-size: 0.62rem;"></i> <?= htmlspecialchars($empRuleCfg['title']) ?>
                                        </span>
                                        <span class="badge" style="background: rgba(59, 130, 246, 0.12); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.25); font-size: 0.68rem; font-weight: 600; padding: 2px 7px; border-radius: 4px;">
                                            <i class="fa-solid fa-business-time" style="font-size: 0.62rem;"></i> <?= htmlspecialchars($row['shift_name'] ?? 'General Shift') ?>
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <!-- Base Salary + Quick Edit -->
                            <td>
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <strong style="color: #cbd5e1; font-size: 0.95rem;">₹<?= number_format($row['base_salary'], 0) ?></strong>
                                    <button type="button" class="btn btn-small" title="Edit Base Salary"
                                            onclick="openEditSalaryModal(<?= $row['user_id'] ?>, '<?= htmlspecialchars(addslashes($row['name'])) ?>', <?= $row['base_salary'] ?>)"
                                            style="padding: 2px 6px; font-size: 0.7rem; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); border-radius: 4px; color: #94a3b8;">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                </div>
                            </td>

                            <!-- Total Month Days (Ongoing vs Full Month) -->
                            <td style="text-align: center; font-weight: 700; color: #cbd5e1;">
                                <?php if ($isCurrentMonth): ?>
                                    <span title="<?= $daysElapsed ?> of <?= $row['total_days_in_month'] ?> days elapsed as of <?= date('d M Y') ?>">
                                        <strong style="color: #38bdf8;"><?= $daysElapsed ?></strong> / <?= $row['total_days_in_month'] ?>d
                                    </span>
                                <?php else: ?>
                                    <?= $row['total_days_in_month'] ?>d
                                <?php endif; ?>
                            </td>

                            <!-- Present Days -->
                            <td style="text-align: center;">
                                <span class="badge" style="background: rgba(16, 185, 129, 0.15); color: #10b981; font-weight: 700; font-size: 0.9rem;">
                                    <?= $row['present_days'] ?>d
                                </span>
                            </td>

                            <!-- Weekday Absent Days (A) -->
                            <td style="text-align: center;">
                                <?php if ($row['weekday_absents'] > 0): ?>
                                    <span class="badge" style="background: rgba(239, 68, 68, 0.18); color: #ef4444; font-weight: 700; font-size: 0.9rem;">
                                        <?= $row['weekday_absents'] ?>d
                                    </span>
                                <?php else: ?>
                                    <span class="badge" style="background: rgba(16, 185, 129, 0.15); color: #10b981; font-weight: 700; font-size: 0.9rem;">
                                        0d
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- Sunday Penalty Added -->
                            <td style="text-align: center;">
                                <?php if ($row['sunday_cut_days'] > 0): ?>
                                    <span class="badge" style="background: rgba(244, 63, 94, 0.18); color: #fb7185; font-weight: 700;">
                                        +<?= $row['sunday_cut_days'] ?> Sunday
                                    </span>
                                <?php else: ?>
                                    <span style="color: var(--text-muted); font-size: 0.82rem;">0</span>
                                <?php endif; ?>
                            </td>

                            <!-- Total Cut Days -->
                            <td style="text-align: center;">
                                <?php if ($row['total_cut_days'] > 0): ?>
                                    <span class="badge" style="background: rgba(245, 158, 11, 0.2); color: #f59e0b; font-weight: 700; padding: 4px 8px;">
                                        <?= $row['total_cut_days'] ?> Days Cut
                                    </span>
                                <?php else: ?>
                                    <span class="badge" style="background: rgba(16, 185, 129, 0.15); color: #10b981; font-weight: 700;">
                                        0 Cut
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- Payable Days -->
                            <td style="text-align: center; font-weight: 600; color: #60a5fa;">
                                <?= $row['payable_days'] ?> / <?= $row['total_days_in_month'] ?>
                            </td>

                            <!-- Per Day Rate -->
                            <td style="color: #94a3b8; font-size: 0.85rem;">
                                ₹<?= number_format($row['per_day_rate'], 2) ?>
                            </td>

                            <!-- Late / Group Penalty Cut -->
                            <td>
                                <?php
                                    $lateCutAmt = (float) ($row['late_penalty_amount'] ?? 0);
                                    $gCount = (int) ($row['grace_count'] ?? 0);
                                    $mCount = (int) ($row['minor_delay_count'] ?? 0);
                                    $majCount = (int) ($row['major_delay_count'] ?? 0);
                                    $hdCount = (int) ($row['group_half_day_count'] ?? 0);
                                ?>
                                <?php if ($lateCutAmt > 0): ?>
                                    <strong style="color: #f59e0b; white-space: nowrap;">-₹<?= number_format($lateCutAmt, 2) ?></strong>
                                <?php else: ?>
                                    <span style="color: #94a3b8; font-weight: 600;">₹0.00</span>
                                <?php endif; ?>
                                <div style="display: flex; flex-wrap: wrap; gap: 3px; margin-top: 2px;">
                                    <?php if ($gCount > 0): ?>
                                        <span class="badge" style="background: rgba(16,185,129,0.15); color: #10b981; font-size: 0.64rem !important; padding: 1px 4px !important;">Grace: <?= $gCount ?></span>
                                    <?php endif; ?>
                                    <?php if ($mCount > 0): ?>
                                        <span class="badge" style="background: rgba(56,189,248,0.15); color: #38bdf8; font-size: 0.64rem !important; padding: 1px 4px !important;">Minor: <?= $mCount ?></span>
                                    <?php endif; ?>
                                    <?php if ($majCount > 0): ?>
                                        <span class="badge" style="background: rgba(245,158,11,0.15); color: #f59e0b; font-size: 0.64rem !important; padding: 1px 4px !important;">Major: <?= $majCount ?></span>
                                    <?php endif; ?>
                                    <?php if ($hdCount > 0): ?>
                                        <span class="badge" style="background: rgba(239,68,68,0.15); color: #ef4444; font-size: 0.64rem !important; padding: 1px 4px !important;">Half: <?= $hdCount ?></span>
                                    <?php endif; ?>
                                    <?php if ($gCount === 0 && $mCount === 0 && $majCount === 0 && $hdCount === 0): ?>
                                        <small style="color: #64748b; font-size: 0.68rem;">On Time</small>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <!-- Total Deduction Amount -->
                            <td>
                                <?php if ($row['deduction_amount'] > 0): ?>
                                    <strong style="color: #ef4444; font-size: 0.95rem;">-₹<?= number_format($row['deduction_amount'], 2) ?></strong>
                                    <div style="font-size: 0.72rem; color: #94a3b8; margin-top: 3px; line-height: 1.35;">
                                        <?php 
                                            $absAmt = (float) ($row['absent_deduction_amount'] ?? 0);
                                            $lateAmt = (float) ($row['late_penalty_amount'] ?? 0);
                                        ?>
                                        <?php if ($absAmt > 0 && $lateAmt > 0): ?>
                                            <span>Absent: ₹<?= number_format($absAmt, 0) ?></span> + 
                                            <span style="color: #fbbf24;">Late: ₹<?= number_format($lateAmt, 0) ?></span>
                                        <?php elseif ($lateAmt > 0): ?>
                                            <span style="color: #fbbf24; font-weight: 600;">(Only Late Penalty)</span>
                                        <?php elseif ($absAmt > 0): ?>
                                            <span>(<?= $row['total_cut_days'] ?>d Absent Cut)</span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span style="color: #10b981; font-weight: 600;">₹0.00</span>
                                <?php endif; ?>
                            </td>

                            <!-- Net Salary -->
                            <td>
                                <strong style="color: #10b981; font-size: 1.05rem; font-weight: 800;">
                                    ₹<?= number_format($row['net_salary'], 2) ?>
                                </strong>
                            </td>

                            <!-- Payment Status -->
                            <td>
                                <?php if ($isRowPaid): ?>
                                    <span class="badge" style="background: rgba(16, 185, 129, 0.2); color: #10b981; font-weight: 700; padding: 4px 8px; border: 1px solid rgba(16, 185, 129, 0.4); display: inline-flex; align-items: center; gap: 4px; border-radius: 6px;">
                                        <i class="fa-solid fa-circle-check"></i> Paid
                                    </span>
                                    <div style="font-size: 0.74rem; color: #94a3b8; margin-top: 3px; line-height: 1.3;">
                                        <?= htmlspecialchars($row['payment_method'] ?? 'Bank') ?>
                                        <?php if (!empty($row['payment_date'])): ?>
                                            • <?= date('d M', strtotime($row['payment_date'])) ?>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="badge" style="background: rgba(239, 68, 68, 0.18); color: #ef4444; font-weight: 700; padding: 4px 8px; border: 1px solid rgba(239, 68, 68, 0.3); display: inline-flex; align-items: center; gap: 4px; border-radius: 6px;">
                                        <i class="fa-solid fa-clock"></i> Unpaid
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- Action: Pay / Details / Slip / Print Button -->
                            <td style="white-space: nowrap;">
                                <?php if ($isRowPaid): ?>
                                    <button type="button" class="btn btn-small" 
                                            onclick="openPaymentInfoModal(<?= htmlspecialchars(json_encode($row)) ?>)"
                                            title="View Payment Details"
                                            style="font-size: 0.78rem; padding: 5px 9px; border-radius: 6px; background: rgba(16, 185, 129, 0.15); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.3); display: inline-flex; align-items: center; gap: 4px; margin-right: 4px;">
                                        <i class="fa-solid fa-receipt"></i> Details
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-small" 
                                            onclick="openPaymentModal(<?= htmlspecialchars(json_encode($row)) ?>)"
                                            title="Record Salary Payment"
                                            style="font-size: 0.78rem; padding: 5px 9px; border-radius: 6px; background: #059669; color: #fff; border: 1px solid #10b981; display: inline-flex; align-items: center; gap: 4px; margin-right: 4px;">
                                        <i class="fa-solid fa-money-bill-wave"></i> Pay
                                    </button>
                                <?php endif; ?>
                                <button type="button" class="btn btn-small btn-primary" 
                                        onclick="viewSalarySlip(<?= htmlspecialchars(json_encode($row)) ?>, '<?= htmlspecialchars(addslashes($monthLabel)) ?>')"
                                        style="font-size: 0.78rem; padding: 5px 9px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-file-invoice"></i> Slip
                                </button>
                                <button type="button" class="btn btn-small btn-light" 
                                        onclick="printEmployeeSlip(<?= htmlspecialchars(json_encode($row)) ?>, '<?= htmlspecialchars(addslashes($monthLabel)) ?>')"
                                        title="Print Salary Slip for this employee"
                                        style="font-size: 0.78rem; padding: 5px 9px; border-radius: 6px; display: inline-flex; align-items: center; gap: 4px; margin-left: 4px;">
                                    <i class="fa-solid fa-print"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- 6. SALARY SLIP MODAL -->
<div id="salarySlipModal" class="custom-modal-backdrop" style="display: none;">
    <div class="custom-modal-content" style="max-width: 650px; background: #0f172a; border: 1px solid #38bdf8; border-radius: 14px; box-shadow: 0 20px 40px rgba(0,0,0,0.8); padding: 24px; color: #fff;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid rgba(56, 189, 248, 0.3); padding-bottom: 14px; margin-bottom: 16px;">
            <div>
                <h3 style="margin: 0; font-size: 1.3rem; color: #38bdf8; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-building"></i> Snowball Productivity Suite
                </h3>
                <p style="margin: 3px 0 0; color: #94a3b8; font-size: 0.85rem;">Official Monthly Pay Statement (Salary Slip)</p>
            </div>
            <button type="button" onclick="closeSalarySlipModal()" style="background: none; border: none; color: #94a3b8; font-size: 1.4rem; cursor: pointer;">&times;</button>
        </div>

        <div id="slipBodyContent">
            <!-- Populated via JavaScript -->
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 14px;">
            <button type="button" class="btn btn-light" onclick="closeSalarySlipModal()">Close</button>
            <button type="button" class="btn btn-primary" onclick="printSingleSlip()"><i class="fa-solid fa-print"></i> Print Slip</button>
        </div>
    </div>
</div>

<!-- Dedicated Hidden Container for Salary Slip Print -->
<div id="salarySlipPrintArea"></div>

<!-- 7. EDIT BASE SALARY MODAL -->
<div id="editSalaryModal" class="custom-modal-backdrop" style="display: none;">
    <div class="custom-modal-content" style="max-width: 420px; background: #0f172a; border: 1px solid #38bdf8; border-radius: 12px; box-shadow: 0 20px 40px rgba(0,0,0,0.8); padding: 20px; color: #fff;">
        <h3 style="margin: 0 0 12px; font-size: 1.15rem; color: #38bdf8;">
            <i class="fa-solid fa-pen-to-square"></i> Update Base Salary
        </h3>
        <p id="editSalaryEmpName" style="color: #cbd5e1; font-size: 0.9rem; margin-bottom: 14px;"></p>
        
        <form id="editSalaryForm" onsubmit="submitBaseSalaryUpdate(event)">
            <input type="hidden" id="editSalaryUserId" value="">
            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 6px;">
                Monthly Base Salary (₹):
            </label>
            <input type="number" id="editSalaryAmount" step="100" min="0" required
                   style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid #38bdf8; background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 1.1rem; font-weight: 700; margin-bottom: 18px;">
            
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn btn-light" onclick="closeEditSalaryModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="saveSalaryBtn">Save Salary</button>
            </div>
        </form>
    </div>
</div>

<!-- 8. RECORD SALARY PAYMENT MODAL -->
<div id="salaryPaymentModal" class="custom-modal-backdrop" style="display: none;">
    <div class="custom-modal-content" style="max-width: 520px; background: #0f172a; border: 1px solid #10b981; border-radius: 14px; box-shadow: 0 20px 40px rgba(0,0,0,0.85); padding: 22px; color: #fff;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(16, 185, 129, 0.3); padding-bottom: 12px; margin-bottom: 16px;">
            <h3 style="margin: 0; font-size: 1.2rem; color: #10b981; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-money-bill-wave"></i> Record Salary Payment
            </h3>
            <button type="button" onclick="closePaymentModal()" style="background: none; border: none; color: #94a3b8; font-size: 1.4rem; cursor: pointer;">&times;</button>
        </div>

        <div style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 10px; padding: 12px 14px; margin-bottom: 16px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px;">
                <div>
                    <strong id="payEmpName" style="color: #fff; font-size: 1.05rem; display: block;"></strong>
                    <span id="payEmpCode" style="color: #38bdf8; font-size: 0.8rem; font-weight: 600;"></span>
                </div>
                <div style="text-align: right;">
                    <small style="color: #94a3b8; display: block; font-size: 0.72rem;">Pay Period</small>
                    <strong id="payMonthLabel" style="color: #fff; font-size: 0.88rem;"><?= htmlspecialchars($monthLabel) ?></strong>
                </div>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: baseline; border-top: 1px dashed rgba(255,255,255,0.1); padding-top: 8px; margin-top: 8px;">
                <span style="font-size: 0.85rem; color: #cbd5e1;">Net Calculated Salary:</span>
                <strong id="payNetSalaryText" style="font-size: 1.2rem; color: #10b981;">₹0.00</strong>
            </div>
        </div>

        <form id="recordSalaryPaymentForm" onsubmit="submitSalaryPayment(event)">
            <input type="hidden" id="payUserId" value="">
            <input type="hidden" id="payMonth" value="<?= htmlspecialchars($month) ?>">
            <input type="hidden" id="payBaseSalary" value="0">
            <input type="hidden" id="payTotalCutDays" value="0">
            <input type="hidden" id="payDeductionAmount" value="0">
            <input type="hidden" id="payNetSalary" value="0">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 5px;">
                        Amount to Pay (₹) <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="number" id="payPaidAmount" step="1" min="0" required
                           style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid #10b981; background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 1rem; font-weight: 700;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 5px;">
                        Payment Date <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="date" id="payDate" required
                           style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.9rem;">
                </div>
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 5px;">
                    Payment Method / Mode <span style="color: #ef4444;">*</span>
                </label>
                <select id="payMethod" required
                        style="width: 100%; padding: 9px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: #1e293b; color: #fff; font-size: 0.9rem;">
                    <option value="Bank Transfer">Bank Transfer (NEFT / RTGS / IMPS)</option>
                    <option value="UPI / Online">UPI / Online (GPay / PhonePe / Paytm)</option>
                    <option value="Cash">Cash</option>
                    <option value="Cheque">Cheque</option>
                    <option value="Demand Draft">Demand Draft</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 5px;">
                    UTR / Cheque / Transaction Ref No:
                </label>
                <input type="text" id="payReference" placeholder="e.g. UTR / Txn ID / Cheque #123456"
                       style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.9rem;">
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #94a3b8; margin-bottom: 5px;">
                    Remarks / Notes:
                </label>
                <input type="text" id="payRemarks" placeholder="Optional notes e.g. Transferred via company corporate a/c"
                       style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(15, 23, 42, 0.9); color: #fff; font-size: 0.9rem;">
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 14px;">
                <button type="button" class="btn btn-light" onclick="closePaymentModal()">Cancel</button>
                <button type="submit" class="btn btn-primary" id="savePaymentBtn" style="background: #059669; border-color: #10b981;">
                    <i class="fa-solid fa-check"></i> Mark as Paid
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 9. VIEW SALARY PAYMENT INFO MODAL -->
<div id="salaryPaymentInfoModal" class="custom-modal-backdrop" style="display: none;">
    <div class="custom-modal-content" style="max-width: 480px; background: #0f172a; border: 1px solid #38bdf8; border-radius: 14px; box-shadow: 0 20px 40px rgba(0,0,0,0.85); padding: 22px; color: #fff;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(56, 189, 248, 0.3); padding-bottom: 12px; margin-bottom: 16px;">
            <h3 style="margin: 0; font-size: 1.2rem; color: #38bdf8; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-receipt"></i> Salary Payment Details
            </h3>
            <button type="button" onclick="closePaymentInfoModal()" style="background: none; border: none; color: #94a3b8; font-size: 1.4rem; cursor: pointer;">&times;</button>
        </div>

        <div id="paymentInfoContent">
            <!-- Populated via JavaScript -->
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 14px;">
            <button type="button" class="btn btn-danger" id="revertPaymentBtn" onclick="confirmRevertSalaryPayment()" style="background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.4); font-size: 0.84rem;">
                <i class="fa-solid fa-rotate-left"></i> Revert to Unpaid
            </button>
            <button type="button" class="btn btn-light" onclick="closePaymentInfoModal()">Close</button>
        </div>
    </div>
</div>

<!-- Styles & Interactive Autocomplete Scripts -->
<style>
.custom-modal-backdrop {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0, 0, 0, 0.75);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    padding: 16px;
}
.custom-modal-content {
    width: 100%;
}
.emp-suggestions-dropdown {
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    right: 0;
    z-index: 9999;
    background: #0f172a;
    border: 1px solid #38bdf8;
    border-radius: 10px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.7), 0 0 15px rgba(56, 189, 248, 0.25);
    max-height: 280px;
    overflow-y: auto;
}
.emp-suggestion-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 14px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    cursor: pointer;
    transition: background 0.15s ease;
}
.emp-suggestion-item:last-child {
    border-bottom: none;
}
.emp-suggestion-item:hover,
.emp-suggestion-item.active {
    background: rgba(56, 189, 248, 0.2);
}
.emp-suggestion-left {
    display: flex;
    align-items: center;
    gap: 12px;
}
.emp-suggestion-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: rgba(56, 189, 248, 0.2);
    color: #38bdf8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.9rem;
    flex-shrink: 0;
}
.emp-suggestion-name {
    font-size: 0.92rem;
    font-weight: 600;
    color: #fff;
}
.emp-suggestion-sub {
    font-size: 0.78rem;
    color: #94a3b8;
    margin-top: 2px;
}
.emp-suggestion-badge {
    background: rgba(56, 189, 248, 0.15);
    color: #38bdf8;
    border: 1px solid rgba(56, 189, 248, 0.3);
    border-radius: 6px;
    padding: 3px 8px;
    font-size: 0.72rem;
    font-weight: 600;
    white-space: nowrap;
}

/* Attendance Deduction Rule Filter Cards */
.rule-filter-card {
    transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease, border-color 0.2s ease, background-color 0.2s ease;
    user-select: none;
}
.rule-filter-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.45);
}
.rule-filter-card.is-active {
    transform: translateY(-2px);
    box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.8), 0 10px 25px rgba(0, 0, 0, 0.5);
}
.rule-count-pill {
    transition: transform 0.15s ease, filter 0.15s ease;
}
.rule-filter-card:hover .rule-count-pill {
    transform: scale(1.06);
    filter: brightness(1.2);
}
.salary-employee-row {
    transition: opacity 0.2s ease;
}

/* Printable Salary Slip Styles */
#salarySlipPrintArea {
    display: none;
}

@media print {
    @page {
        size: A4 portrait;
        margin: 12mm 15mm;
    }

    body.printing-single-slip {
        background: #fff !important;
        color: #000 !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Hide EVERYTHING on the page when printing a single slip */
    body.printing-single-slip * {
        visibility: hidden !important;
    }

    /* Except the salary slip print container and its contents */
    body.printing-single-slip #salarySlipPrintArea,
    body.printing-single-slip #salarySlipPrintArea * {
        visibility: visible !important;
    }

    body.printing-single-slip #salarySlipPrintArea {
        display: block !important;
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 10px 15px !important;
        background: #fff !important;
        color: #000 !important;
        box-sizing: border-box !important;
        font-family: Arial, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    }

    /* Print Slip Card */
    .slip-print-card {
        border: 2px solid #111 !important;
        padding: 16px 20px !important;
        background: #fff !important;
        box-sizing: border-box !important;
        page-break-inside: avoid !important;
    }

    .slip-print-header {
        display: flex !important;
        justify-content: space-between !important;
        align-items: flex-start !important;
        border-bottom: 2px solid #111 !important;
        padding-bottom: 10px !important;
        margin-bottom: 12px !important;
    }

    .slip-print-header h2 {
        margin: 0 !important;
        font-size: 18pt !important;
        font-weight: 800 !important;
        letter-spacing: 0.5px !important;
        color: #000 !important;
        line-height: 1.2 !important;
    }

    .slip-print-header p {
        margin: 2px 0 0 !important;
        font-size: 8.5pt !important;
        color: #444 !important;
    }

    .slip-print-title-box {
        text-align: right !important;
    }

    .slip-print-title-box h3 {
        margin: 0 !important;
        font-size: 13pt !important;
        font-weight: 700 !important;
        color: #000 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
    }

    .slip-print-title-box p {
        margin: 2px 0 0 !important;
        font-size: 9pt !important;
        color: #222 !important;
    }

    /* Tables in Print Slip */
    .slip-print-table {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 10px !important;
        font-size: 9pt !important;
    }

    .slip-print-table th,
    .slip-print-table td {
        border: 1px solid #777 !important;
        padding: 5px 8px !important;
        color: #000 !important;
    }

    .slip-print-table th {
        background: #f0f0f0 !important;
        font-weight: 700 !important;
        text-align: left !important;
    }

    .slip-print-att-table {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 10px !important;
        font-size: 9pt !important;
        text-align: center !important;
    }

    .slip-print-att-table th,
    .slip-print-att-table td {
        border: 1px solid #777 !important;
        padding: 5px 6px !important;
        color: #000 !important;
        text-align: center !important;
    }

    .slip-print-att-table th {
        background: #f3f4f6 !important;
        font-weight: 700 !important;
        font-size: 8.5pt !important;
    }

    .slip-print-fin-table {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 10px !important;
        font-size: 9pt !important;
    }

    .slip-print-fin-table th,
    .slip-print-fin-table td {
        border: 1px solid #777 !important;
        padding: 6px 8px !important;
        color: #000 !important;
    }

    .slip-print-fin-table th {
        background: #e5e7eb !important;
        font-weight: 700 !important;
    }

    .slip-print-net {
        background: #f0fdf4 !important;
        font-size: 10.5pt !important;
        font-weight: 800 !important;
    }

    .slip-print-words {
        background: #fafafa !important;
        border: 1px dashed #777 !important;
        padding: 6px 10px !important;
        margin-bottom: 12px !important;
        font-size: 9pt !important;
    }

    .slip-print-rule-note {
        font-size: 8.5pt !important;
        color: #333 !important;
        margin-bottom: 10px !important;
        padding: 4px 8px !important;
        background: #f8fafc !important;
        border-left: 3px solid #2563eb !important;
    }

    .slip-print-signatures {
        display: flex !important;
        justify-content: space-between !important;
        margin-top: 30px !important;
        padding-top: 5px !important;
    }

    .slip-print-sig-col {
        text-align: center !important;
        width: 28% !important;
    }

    .slip-print-sig-line {
        border-top: 1px solid #333 !important;
        margin-bottom: 4px !important;
    }

    .slip-print-sig-col p {
        margin: 0 !important;
        font-size: 8pt !important;
        font-weight: 600 !important;
        color: #222 !important;
    }

    .slip-print-footer-note {
        margin-top: 12px !important;
        font-size: 7.5pt !important;
        color: #666 !important;
        text-align: center !important;
        border-top: 1px dotted #ccc !important;
        padding-top: 5px !important;
    }

    /* Fallback full payroll print when not single slip */
    body:not(.printing-single-slip) .filter-panel,
    body:not(.printing-single-slip) .quick-preset-bar,
    body:not(.printing-single-slip) .button-row,
    body:not(.printing-single-slip) #salaryFilterForm,
    body:not(.printing-single-slip) .custom-modal-backdrop,
    body:not(.printing-single-slip) .btn,
    body:not(.printing-single-slip) .backend-work-navbar,
    body:not(.printing-single-slip) .backend-work-page-head {
        display: none !important;
    }
    body:not(.printing-single-slip), 
    body:not(.printing-single-slip) .panel, 
    body:not(.printing-single-slip) table {
        background: #fff !important;
        color: #000 !important;
    }
    body:not(.printing-single-slip) th, 
    body:not(.printing-single-slip) td {
        border: 1px solid #ddd !important;
        color: #000 !important;
    }
}
</style>

<script>
// Rule filtering state & configuration
window.__serverRuleFilterActive = '<?= htmlspecialchars($ruleFilter) ?>';
window.__currentClientRuleFilter = '<?= htmlspecialchars($ruleFilter) ?>';
window.__rulesConfig = <?= json_encode($rulesConfig) ?>;
window.__clearRuleUrl = '<?= $buildSalaryUrl(['rule' => null]) ?>#salaryReportTablePanel';

function handleRuleCardClick(ruleCode, toggleUrl) {
    if (window.__serverRuleFilterActive !== '') {
        window.location.href = toggleUrl;
        return;
    }

    const targetRule = (window.__currentClientRuleFilter === ruleCode) ? '' : ruleCode;
    applyClientRuleFilter(targetRule);

    let newUrl;
    if (!targetRule) {
        newUrl = '<?= $buildSalaryUrl(['rule' => null]) ?>';
    } else {
        newUrl = '<?= $buildSalaryUrl(['rule' => '__RULE__']) ?>'.replace('__RULE__', targetRule);
    }
    if (window.history && window.history.replaceState) {
        window.history.replaceState({ rule: targetRule }, '', newUrl);
    }

    const hiddenRuleInput = document.getElementById('hiddenRule');
    if (hiddenRuleInput) {
        hiddenRuleInput.value = targetRule;
    }

    const tablePanel = document.getElementById('salaryReportTablePanel');
    if (tablePanel) {
        tablePanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

function applyClientRuleFilter(ruleCode) {
    window.__currentClientRuleFilter = ruleCode;
    const rows = document.querySelectorAll('#salaryRegisterTable tbody tr.salary-employee-row');
    const noRow = document.getElementById('noClientRuleFilterRow');
    let visibleCount = 0;

    rows.forEach(function(r) {
        const rowRule = r.getAttribute('data-rule-row');
        if (!ruleCode || rowRule === ruleCode) {
            r.style.display = '';
            visibleCount++;
        } else {
            r.style.display = 'none';
        }
    });

    if (noRow) {
        noRow.style.display = (visibleCount === 0 && rows.length > 0) ? '' : 'none';
    }

    const countSpan = document.getElementById('salaryVisibleEmpCount');
    if (countSpan) {
        countSpan.textContent = visibleCount;
    }

    document.querySelectorAll('.rule-filter-card').forEach(function(card) {
        const cRule = card.getAttribute('data-rule');
        const isActive = (ruleCode && cRule === ruleCode);
        card.classList.toggle('is-active', isActive);

        const cfg = window.__rulesConfig[cRule];
        if (cfg) {
            card.style.background = isActive ? cfg.active_bg : cfg.bg;
            card.style.border = isActive ? ('2px solid ' + cfg.active_border) : ('1px solid ' + cfg.border);

            let actBadge = card.querySelector('.rule-active-indicator');
            if (isActive) {
                if (!actBadge) {
                    actBadge = document.createElement('span');
                    actBadge.className = 'rule-active-indicator';
                    actBadge.style.cssText = 'position: absolute; top: -9px; right: 10px; background: ' + cfg.color + '; color: #0f172a; font-size: 0.65rem; font-weight: 800; padding: 2px 8px; border-radius: 10px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 2px 6px rgba(0,0,0,0.5);';
                    actBadge.textContent = '✓ ACTIVE FILTER';
                    card.appendChild(actBadge);
                }
            } else if (actBadge) {
                actBadge.remove();
            }

            const actionHint = card.querySelector('.rule-card-action-hint');
            if (actionHint) {
                actionHint.innerHTML = isActive ? 'Show all employees &times;' : ('View ' + cfg.count + ' employees ↓');
            }
        }
    });

    let headerBadge = document.getElementById('activeRuleFilterBadge');
    if (ruleCode && window.__rulesConfig[ruleCode]) {
        const cfg = window.__rulesConfig[ruleCode];
        if (!headerBadge) {
            headerBadge = document.createElement('span');
            headerBadge.id = 'activeRuleFilterBadge';
            headerBadge.style.cssText = 'font-size: 0.76rem; padding: 3px 10px; border-radius: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;';
            const h2 = document.querySelector('#salaryReportTablePanel h2');
            if (h2) h2.appendChild(headerBadge);
        }
        headerBadge.style.background = cfg.bg;
        headerBadge.style.color = cfg.color;
        headerBadge.style.border = '1px solid ' + cfg.border;
        headerBadge.innerHTML = `<i class="fa-solid fa-filter"></i> Rule: ${escapeSalHtml(cfg.title)} (${visibleCount} Emp) <a href="#" onclick="clearRuleFilter(); return false;" style="color: ${cfg.color}; margin-left: 6px; text-decoration: none; font-weight: 900; font-size: 0.95rem;" title="Clear Rule Filter">&times;</a>`;
    } else if (headerBadge) {
        headerBadge.remove();
    }
}

function clearRuleFilter() {
    if (window.__serverRuleFilterActive !== '') {
        window.location.href = window.__clearRuleUrl;
    } else {
        applyClientRuleFilter('');
        const hiddenRuleInput = document.getElementById('hiddenRule');
        if (hiddenRuleInput) hiddenRuleInput.value = '';
        if (window.history && window.history.replaceState) {
            window.history.replaceState({ rule: '' }, '', '<?= $buildSalaryUrl(['rule' => null]) ?>');
        }
    }
}

// Employees list for live search dropdown
const salaryEmployeesList = <?= json_encode(array_values(array_map(function($e) {
    return [
        'id' => (int) $e['id'],
        'name' => (string) ($e['name'] ?? ''),
        'code' => (string) ($e['employee_code'] ?: ('EMP-' . $e['id'])),
        'department' => (string) ($e['department'] ?? 'Staff'),
    ];
}, $employeeOptions))) ?>;

const salInput = document.getElementById('empSalaryQueryInput');
const salDropdown = document.getElementById('salaryEmpSuggestionsList');
const salForm = document.getElementById('salaryFilterForm');
const salHiddenUserId = document.getElementById('hiddenUserId');

let salActiveIndex = -1;
let salMatches = [];

function escapeSalHtml(str) {
    return String(str).replace(/[&<>"']/g, function(m) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
    });
}

function highlightSalMatch(text, query) {
    if (!query) return text;
    const cleanQ = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    const regex = new RegExp('(' + cleanQ + ')', 'gi');
    return text.replace(regex, '<span style="color: #38bdf8; font-weight: 700; text-decoration: underline;">$1</span>');
}

function renderSalSuggestions(q) {
    if (!salDropdown) return;
    const query = q.trim().toLowerCase();
    if (!query) {
        salDropdown.style.display = 'none';
        salDropdown.innerHTML = '';
        salMatches = [];
        salActiveIndex = -1;
        return;
    }

    salMatches = salaryEmployeesList.filter(emp => {
        const nameM = emp.name.toLowerCase().includes(query);
        const codeM = emp.code.toLowerCase().includes(query);
        const idM = String(emp.id) === query || ('emp-' + emp.id).toLowerCase().includes(query);
        const deptM = emp.department.toLowerCase().includes(query);
        return nameM || codeM || idM || deptM;
    });

    if (salMatches.length === 0) {
        salDropdown.innerHTML = `
            <div style="padding: 12px 14px; text-align: center; color: #94a3b8; font-size: 0.86rem;">
                <i class="fa-solid fa-circle-exclamation" style="color: #f59e0b; margin-right: 6px;"></i>
                Koi employee match nahi hua: "<strong>${escapeSalHtml(query)}</strong>"
            </div>
        `;
        salDropdown.style.display = 'block';
        salActiveIndex = -1;
        return;
    }

    let html = '';
    salMatches.forEach((emp, idx) => {
        const initial = (emp.name.charAt(0) || 'E').toUpperCase();
        html += `
            <div class="emp-suggestion-item" data-index="${idx}" onmousedown="selectSalSuggestion(${idx})">
                <div class="emp-suggestion-left">
                    <div class="emp-suggestion-avatar">${initial}</div>
                    <div>
                        <div class="emp-suggestion-name">${highlightSalMatch(escapeSalHtml(emp.name), query)}</div>
                        <div class="emp-suggestion-sub">
                            ${highlightSalMatch(escapeSalHtml(emp.code), query)} • ${escapeSalHtml(emp.department)}
                        </div>
                    </div>
                </div>
                <span class="emp-suggestion-badge">
                    Select <i class="fa-solid fa-arrow-right" style="font-size: 0.65rem; margin-left: 2px;"></i>
                </span>
            </div>
        `;
    });

    salDropdown.innerHTML = html;
    salDropdown.style.display = 'block';
    salActiveIndex = -1;
}

window.selectSalSuggestion = function(idx) {
    if (!salMatches[idx]) return;
    const emp = salMatches[idx];
    salInput.value = emp.code ? emp.code : emp.name;
    salHiddenUserId.value = emp.id;
    salDropdown.style.display = 'none';
    salForm.submit();
};

if (salInput) {
    salInput.addEventListener('input', function() {
        salHiddenUserId.value = '';
        renderSalSuggestions(this.value);
    });

    salInput.addEventListener('focus', function() {
        if (this.value.trim()) {
            renderSalSuggestions(this.value);
        }
    });

    salInput.addEventListener('keydown', function(e) {
        const items = salDropdown.querySelectorAll('.emp-suggestion-item');
        if (!items.length || salDropdown.style.display === 'none') return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            salActiveIndex = (salActiveIndex + 1) % items.length;
            items.forEach((it, i) => it.classList.toggle('active', i === salActiveIndex));
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            salActiveIndex = (salActiveIndex - 1 + items.length) % items.length;
            items.forEach((it, i) => it.classList.toggle('active', i === salActiveIndex));
        } else if (e.key === 'Enter') {
            if (salActiveIndex >= 0 && salActiveIndex < items.length) {
                e.preventDefault();
                selectSalSuggestion(salActiveIndex);
            }
        } else if (e.key === 'Escape') {
            salDropdown.style.display = 'none';
        }
    });

    document.addEventListener('click', function(e) {
        if (salInput && salDropdown && !salInput.contains(e.target) && !salDropdown.contains(e.target)) {
            salDropdown.style.display = 'none';
        }
    });
}

// Number to Indian Rupee Words
function salaryAmountInWords(num) {
    num = Math.round(Number(num) || 0);
    if (num <= 0) return 'Rupees Zero Only';
    const a = ['', 'One ', 'Two ', 'Three ', 'Four ', 'Five ', 'Six ', 'Seven ', 'Eight ', 'Nine ', 'Ten ', 'Eleven ', 'Twelve ', 'Thirteen ', 'Fourteen ', 'Fifteen ', 'Sixteen ', 'Seventeen ', 'Eighteen ', 'Nineteen '];
    const b = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
    const s = ('000000000' + num).slice(-9);
    const match = s.match(/^(\d{2})(\d{2})(\d{2})(\d{1})(\d{2})$/);
    if (!match) return 'Rupees ' + num + ' Only';
    let str = '';
    str += (Number(match[1]) !== 0) ? (a[Number(match[1])] || b[Number(match[1][0])] + ' ' + a[Number(match[1][1])]) + 'Crore ' : '';
    str += (Number(match[2]) !== 0) ? (a[Number(match[2])] || b[Number(match[2][0])] + ' ' + a[Number(match[2][1])]) + 'Lakh ' : '';
    str += (Number(match[3]) !== 0) ? (a[Number(match[3])] || b[Number(match[3][0])] + ' ' + a[Number(match[3][1])]) + 'Thousand ' : '';
    str += (Number(match[4]) !== 0) ? (a[Number(match[4])] || b[Number(match[4][0])] + ' ' + a[Number(match[4][1])]) + 'Hundred ' : '';
    str += (Number(match[5]) !== 0) ? ((str !== '') ? 'and ' : '') + (a[Number(match[5])] || b[Number(match[5][0])] + ' ' + a[Number(match[5][1])]) : '';
    return 'Rupees ' + str.trim() + ' Only';
}

// Generate Printable Single Slip Content
function prepareSalarySlipPrint(emp, monthLabel) {
    const area = document.getElementById('salarySlipPrintArea');
    if (!area || !emp) return;

    const rate = Number(emp.per_day_rate || 0).toFixed(2);
    const baseSalary = Number(emp.base_salary || 0).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    const absentDeduction = (Number(emp.weekday_absents || 0) * Number(emp.per_day_rate || 0)).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    const sundayDeduction = (Number(emp.sunday_cut_days || 0) * Number(emp.per_day_rate || 0)).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    const totalDeduction = Number(emp.deduction_amount || 0).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    const netSalary = Number(emp.net_salary || 0).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    const words = salaryAmountInWords(emp.net_salary);
    const currentDate = new Date().toLocaleDateString('en-IN', {day: '2-digit', month: 'short', year: 'numeric'});
    const isPaid = (emp.payment_status === 'paid');
    const payStatusHtml = isPaid
        ? `<strong style="color: #047857;">PAID (${escapeSalHtml(emp.payment_method || 'Bank Transfer')} - ${emp.payment_date || ''})</strong>`
        : `<strong style="color: #b91c1c;">UNPAID / PENDING</strong>`;

    area.innerHTML = `
        <div class="slip-print-card">
            <!-- Header -->
            <div class="slip-print-header">
                <div>
                    <h2>SNOWBALL</h2>
                    <p>Biometric Face Attendance & Payroll Operations Suite</p>
                </div>
                <div class="slip-print-title-box">
                    <h3>SALARY PAYSLIP</h3>
                    <p><strong>Period:</strong> ${escapeSalHtml(monthLabel)}</p>
                    <p style="font-size: 8pt; color: #555;">Generated on: ${currentDate}</p>
                </div>
            </div>

            <!-- Employee Details -->
            <table class="slip-print-table">
                <tr>
                    <th style="width: 18%;">Employee Name</th>
                    <td style="width: 32%;"><strong>${escapeSalHtml(emp.name)}</strong></td>
                    <th style="width: 18%;">Employee Code</th>
                    <td style="width: 32%;"><strong>${escapeSalHtml(emp.employee_code)}</strong></td>
                </tr>
                <tr>
                    <th>Department</th>
                    <td>${escapeSalHtml(emp.department || 'Operations')}</td>
                    <th>Designation</th>
                    <td>${escapeSalHtml(emp.designation || 'Staff')}</td>
                </tr>
                <tr>
                    <th>Shift</th>
                    <td>${escapeSalHtml(emp.shift_name || 'General Shift')}</td>
                    <th>Payment Status</th>
                    <td>${payStatusHtml}</td>
                </tr>
            </table>

            <!-- Attendance Summary -->
            <table class="slip-print-att-table">
                <thead>
                    <tr>
                        <th>Total Month Days</th>
                        <th>Present Days</th>
                        <th>Weekday Absent</th>
                        <th>Sunday Penalty</th>
                        <th>Total Cut Days</th>
                        <th>Net Payable Days</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>${emp.total_days_in_month}</strong></td>
                        <td><strong style="color: #047857;">${emp.present_days} Days</strong></td>
                        <td><strong style="color: #b91c1c;">${emp.weekday_absents} Days</strong></td>
                        <td><strong style="color: #b91c1c;">${emp.sunday_cut_days} Days</strong></td>
                        <td><strong style="color: #b45309;">${emp.total_cut_days} Days Cut</strong></td>
                        <td><strong style="color: #1d4ed8; font-size: 10pt;">${emp.payable_days} / ${emp.total_days_in_month} Days</strong></td>
                    </tr>
                </tbody>
            </table>

            <!-- Financials: Earnings & Deductions -->
            <table class="slip-print-fin-table">
                <thead>
                    <tr>
                        <th colspan="2" style="text-align: left; width: 50%;">EARNINGS & ALLOWANCES</th>
                        <th colspan="2" style="text-align: left; width: 50%;">ATTENDANCE DEDUCTIONS</th>
                    </tr>
                    <tr style="background: #f9fafb; font-size: 8.5pt;">
                        <th style="width: 32%;">Description</th>
                        <th style="text-align: right; width: 18%;">Amount (₹)</th>
                        <th style="width: 32%;">Description</th>
                        <th style="text-align: right; width: 18%;">Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Basic Monthly Salary</td>
                        <td style="text-align: right; font-weight: 600;">₹${baseSalary}</td>
                        <td>Absence Cut (${emp.weekday_absents}d × ₹${rate})</td>
                        <td style="text-align: right; color: #b91c1c;">-₹${absentDeduction}</td>
                    </tr>
                    <tr>
                        <td>Per Day Salary Rate</td>
                        <td style="text-align: right; color: #555;">₹${rate}/day</td>
                        <td>Sunday Penalty (${emp.sunday_cut_days}d × ₹${rate})</td>
                        <td style="text-align: right; color: #b91c1c;">-₹${sundayDeduction}</td>
                    </tr>
                    <tr>
                        <td>Special Allowance</td>
                        <td style="text-align: right; color: #555;">₹0.00</td>
                        <td>Other Penalty / Cuts</td>
                        <td style="text-align: right; color: #555;">₹0.00</td>
                    </tr>
                    <tr style="background: #f3f4f6; font-weight: 700; border-top: 2px solid #555;">
                        <td>Gross Earnings</td>
                        <td style="text-align: right;">₹${baseSalary}</td>
                        <td>Total Deductions (${emp.total_cut_days} Days Cut)</td>
                        <td style="text-align: right; color: #b91c1c;">-₹${totalDeduction}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="slip-print-net">
                        <td colspan="2" style="padding: 10px 8px; font-size: 11pt;">
                            <strong>NET PAYABLE SALARY (Take Home):</strong>
                        </td>
                        <td colspan="2" style="padding: 10px 8px; text-align: right; font-size: 13pt; color: #047857;">
                            <strong>₹${netSalary}</strong>
                        </td>
                    </tr>
                </tfoot>
            </table>

            <!-- Rule Note & Amount in words -->
            <div class="slip-print-rule-note">
                <strong>Applied Attendance Deduction Rule:</strong> ${escapeSalHtml(emp.rule_name || 'Standard Attendance Policy')}
            </div>
            ${isPaid ? `
            <div style="background: #f0fdf4; border: 1px solid #86efac; border-radius: 4px; padding: 6px 10px; margin-bottom: 10px; font-size: 8.5pt; color: #166534;">
                <strong><i class="fa-solid fa-circle-check"></i> Disbursement Details:</strong> 
                Disbursed ₹${Number(emp.paid_amount || emp.net_salary).toLocaleString('en-IN', {minimumFractionDigits: 2})} via <strong>${escapeSalHtml(emp.payment_method || 'Bank Transfer')}</strong> on <strong>${emp.payment_date || ''}</strong>
                ${emp.transaction_reference ? ` • Ref/UTR: <strong>${escapeSalHtml(emp.transaction_reference)}</strong>` : ''}
                ${emp.payment_remarks ? ` • Note: <em>${escapeSalHtml(emp.payment_remarks)}</em>` : ''}
            </div>
            ` : `
            <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 4px; padding: 6px 10px; margin-bottom: 10px; font-size: 8.5pt; color: #92400e;">
                <strong>Payment Status:</strong> Unpaid / Pending Disbursement
            </div>
            `}
            <div class="slip-print-words">
                <strong>Amount in Words:</strong> <span>${words}</span>
            </div>

            <!-- Signatures -->
            <div class="slip-print-signatures">
                <div class="slip-print-sig-col">
                    <div class="slip-print-sig-line"></div>
                    <p>Employee Signature</p>
                </div>
                <div class="slip-print-sig-col">
                    <div class="slip-print-sig-line"></div>
                    <p>HR / Payroll Manager</p>
                </div>
                <div class="slip-print-sig-col">
                    <div class="slip-print-sig-line"></div>
                    <p>Authorized Signatory</p>
                </div>
            </div>

            <div class="slip-print-footer-note">
                This is a computer generated pay statement of Snowball. System verified according to biometric facial attendance logs.
            </div>
        </div>
    `;
}

// Print specific employee salary slip
function printEmployeeSlip(emp, monthLabel) {
    if (!emp) return;
    window.activeSlipEmployee = emp;
    window.activeSlipMonthLabel = monthLabel;
    prepareSalarySlipPrint(emp, monthLabel);
    document.body.classList.add('printing-single-slip');
    setTimeout(function() {
        window.print();
    }, 50);
}

// Single employee data if filtered
window.activeSlipEmployee = null;
window.activeSlipMonthLabel = null;
window.salarySingleEmployeeData = <?= (count($employees) === 1) ? json_encode($employees[0]) : 'null' ?>;
window.salarySingleMonthLabel = <?= json_encode($monthLabel) ?>;

window.addEventListener('beforeprint', function () {
    const target = window.activeSlipEmployee || window.salarySingleEmployeeData;
    if (target) {
        prepareSalarySlipPrint(target, window.activeSlipMonthLabel || window.salarySingleMonthLabel);
        document.body.classList.add('printing-single-slip');
    }
});

window.addEventListener('afterprint', function () {
    setTimeout(function () {
        document.body.classList.remove('printing-single-slip');
    }, 200);
});

// Salary Slip Modal Logic
function viewSalarySlip(emp, monthLabel) {
    window.activeSlipEmployee = emp;
    window.activeSlipMonthLabel = monthLabel;
    const modal = document.getElementById('salarySlipModal');
    const container = document.getElementById('slipBodyContent');
    if (!modal || !container) return;

    const rate = Number(emp.per_day_rate).toFixed(2);
    const absentDeduction = (emp.weekday_absents * emp.per_day_rate).toFixed(2);
    const sundayDeduction = (emp.sunday_cut_days * emp.per_day_rate).toFixed(2);
    const isPaid = (emp.payment_status === 'paid');

    container.innerHTML = `
        <div style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.08); border-radius: 10px; padding: 14px; margin-bottom: 16px;">
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; align-items: flex-start;">
                <div>
                    <h4 style="margin: 0; font-size: 1.15rem; color: #fff;">${escapeSalHtml(emp.name)}</h4>
                    <span style="color: #38bdf8; font-size: 0.84rem; font-weight: 600;">${escapeSalHtml(emp.employee_code)}</span> • 
                    <span style="color: #94a3b8; font-size: 0.84rem;">${escapeSalHtml(emp.department)} (${escapeSalHtml(emp.designation)})</span>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 0.82rem; color: #94a3b8;">Pay Period:</div>
                    <strong style="color: #fff; font-size: 0.95rem;">${escapeSalHtml(monthLabel)}</strong>
                    <div style="margin-top: 5px;">
                        ${isPaid 
                            ? `<span style="background: rgba(16, 185, 129, 0.2); color: #10b981; border: 1px solid rgba(16,185,129,0.4); padding: 3px 8px; border-radius: 6px; font-size: 0.76rem; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-circle-check"></i> PAID</span>` 
                            : `<span style="background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid rgba(239,68,68,0.4); padding: 3px 8px; border-radius: 6px; font-size: 0.76rem; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-clock"></i> UNPAID</span>`
                        }
                    </div>
                </div>
            </div>
        </div>

        ${isPaid ? `
        <div style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 8px; padding: 10px 14px; margin-bottom: 14px; font-size: 0.84rem; color: #d1fae5; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
            <div>
                <i class="fa-solid fa-check-double" style="color: #10b981; margin-right: 5px;"></i>
                Paid <strong>₹${Number(emp.paid_amount || emp.net_salary).toLocaleString('en-IN', {minimumFractionDigits: 2})}</strong> on <strong>${emp.payment_date || 'N/A'}</strong> via <strong>${escapeSalHtml(emp.payment_method || 'Bank Transfer')}</strong>
                ${emp.transaction_reference ? ` • Ref/UTR: <code style="background: rgba(0,0,0,0.3); padding: 1px 4px; border-radius: 3px;">${escapeSalHtml(emp.transaction_reference)}</code>` : ''}
            </div>
            ${emp.payment_remarks ? `<div style="color: #94a3b8; font-style: italic;">"${escapeSalHtml(emp.payment_remarks)}"</div>` : ''}
        </div>
        ` : ''}

        <!-- Attendance Breakdown -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: 8px; margin-bottom: 16px;">
            <div style="background: rgba(255,255,255,0.04); border-radius: 8px; padding: 8px 10px; text-align: center;">
                <small style="color: #94a3b8; display: block; font-size: 0.72rem;">Month Days</small>
                <strong style="font-size: 1rem; color: #fff;">${emp.total_days_in_month}</strong>
            </div>
            <div style="background: rgba(16, 185, 129, 0.1); border-radius: 8px; padding: 8px 10px; text-align: center;">
                <small style="color: #10b981; display: block; font-size: 0.72rem;">Present</small>
                <strong style="font-size: 1rem; color: #10b981;">${emp.present_days}d</strong>
            </div>
            <div style="background: rgba(239, 68, 68, 0.1); border-radius: 8px; padding: 8px 10px; text-align: center;">
                <small style="color: #ef4444; display: block; font-size: 0.72rem;">Absents (A)</small>
                <strong style="font-size: 1rem; color: #ef4444;">${emp.weekday_absents}d</strong>
            </div>
            <div style="background: rgba(244, 63, 94, 0.1); border-radius: 8px; padding: 8px 10px; text-align: center;">
                <small style="color: #fb7185; display: block; font-size: 0.72rem;">Sunday Cut</small>
                <strong style="font-size: 1rem; color: #fb7185;">${emp.sunday_cut_days}d</strong>
            </div>
            <div style="background: rgba(245, 158, 11, 0.1); border-radius: 8px; padding: 8px 10px; text-align: center;">
                <small style="color: #f59e0b; display: block; font-size: 0.72rem;">Total Cut</small>
                <strong style="font-size: 1rem; color: #f59e0b;">${emp.total_cut_days}d</strong>
            </div>
            <div style="background: rgba(56, 189, 248, 0.1); border-radius: 8px; padding: 8px 10px; text-align: center;">
                <small style="color: #38bdf8; display: block; font-size: 0.72rem;">Payable Days</small>
                <strong style="font-size: 1rem; color: #38bdf8;">${emp.payable_days}d</strong>
            </div>
        </div>

        <!-- Rule Explanation Card -->
        <div style="background: rgba(56, 189, 248, 0.08); border-left: 3px solid #38bdf8; border-radius: 6px; padding: 8px 12px; margin-bottom: 16px; font-size: 0.82rem; color: #cbd5e1;">
            <strong>Applied Rule:</strong> ${escapeSalHtml(emp.rule_name)}
        </div>

        <!-- Financial Breakdown Table -->
        <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
            <thead>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.1); color: #94a3b8;">
                    <th style="text-align: left; padding: 6px 0;">Earnings & Allowances</th>
                    <th style="text-align: right; padding: 6px 0;">Amount</th>
                    <th style="text-align: left; padding: 6px 0 6px 20px;">Deductions</th>
                    <th style="text-align: right; padding: 6px 0;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.04);">
                    <td style="padding: 8px 0;">Basic Monthly Salary</td>
                    <td style="text-align: right; padding: 8px 0; color: #fff;">₹${Number(emp.base_salary).toLocaleString('en-IN', {minimumFractionDigits: 2})}</td>
                    <td style="padding: 8px 0 8px 20px;">Absence Cut (${emp.weekday_absents}d × ₹${rate})</td>
                    <td style="text-align: right; padding: 8px 0; color: #ef4444;">-₹${absentDeduction}</td>
                </tr>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.04);">
                    <td style="padding: 8px 0; color: #94a3b8;">Per Day Rate</td>
                    <td style="text-align: right; padding: 8px 0; color: #94a3b8;">₹${rate}/day</td>
                    <td style="padding: 8px 0 8px 20px;">Sunday Penalty (${emp.sunday_cut_days}d × ₹${rate})</td>
                    <td style="text-align: right; padding: 8px 0; color: #ef4444;">-₹${sundayDeduction}</td>
                </tr>
                <tr style="border-top: 2px solid rgba(56, 189, 248, 0.4); font-weight: 700;">
                    <td style="padding: 10px 0; color: #cbd5e1;">Gross Earnings</td>
                    <td style="text-align: right; padding: 10px 0; color: #cbd5e1;">₹${Number(emp.base_salary).toLocaleString('en-IN', {minimumFractionDigits: 2})}</td>
                    <td style="padding: 10px 0 10px 20px; color: #ef4444;">Total Deductions (${emp.total_cut_days}d)</td>
                    <td style="text-align: right; padding: 10px 0; color: #ef4444;">-₹${Number(emp.deduction_amount).toLocaleString('en-IN', {minimumFractionDigits: 2})}</td>
                </tr>
                <tr style="background: rgba(16, 185, 129, 0.12); border-radius: 8px;">
                    <td colspan="2" style="padding: 12px 10px; font-size: 1.1rem; font-weight: 800; color: #fff;">
                        Net Payable Salary
                    </td>
                    <td colspan="2" style="padding: 12px 10px; text-align: right; font-size: 1.25rem; font-weight: 800; color: #10b981;">
                        ₹${Number(emp.net_salary).toLocaleString('en-IN', {minimumFractionDigits: 2})}
                    </td>
                </tr>
            </tbody>
        </table>
    `;

    modal.style.display = 'flex';
}

function closeSalarySlipModal() {
    const modal = document.getElementById('salarySlipModal');
    if (modal) modal.style.display = 'none';
    window.activeSlipEmployee = null;
    window.activeSlipMonthLabel = null;
}

function printSingleSlip() {
    const target = window.activeSlipEmployee || window.salarySingleEmployeeData;
    if (target) {
        printEmployeeSlip(target, window.activeSlipMonthLabel || window.salarySingleMonthLabel);
    } else {
        window.print();
    }
}

// Edit Base Salary Modal
function openEditSalaryModal(userId, empName, currentSalary) {
    document.getElementById('editSalaryUserId').value = userId;
    document.getElementById('editSalaryEmpName').innerText = 'Employee: ' + empName;
    document.getElementById('editSalaryAmount').value = currentSalary;
    document.getElementById('editSalaryModal').style.display = 'flex';
}

function closeEditSalaryModal() {
    document.getElementById('editSalaryModal').style.display = 'none';
}

async function submitBaseSalaryUpdate(e) {
    e.preventDefault();
    const userId = document.getElementById('editSalaryUserId').value;
    const amount = document.getElementById('editSalaryAmount').value;
    const btn = document.getElementById('saveSalaryBtn');

    btn.disabled = true;
    btn.innerText = 'Saving...';

    try {
        const res = await fetch('<?= htmlspecialchars(($basePath ?? '') . '/api/salary/update-base') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ user_id: userId, base_salary: amount })
        });
        const data = await res.json();
        if (data.success) {
            alert('Base Salary update ho gayi hai! Page recalculate ho raha hai...');
            window.location.reload();
        } else {
            alert(data.message || 'Update failed');
        }
    } catch (err) {
        alert('Server error: ' + err.message);
    } finally {
        btn.disabled = false;
        btn.innerText = 'Save Salary';
        closeEditSalaryModal();
    }
}

// Export CSV
function exportSalaryToCSV() {
    const table = document.getElementById('salaryRegisterTable');
    if (!table) return;

    let csv = [];
    const rows = table.querySelectorAll('tr');

    for (let i = 0; i < rows.length; i++) {
        let row = [], cols = rows[i].querySelectorAll('td, th');
        // Ignore the last column (Action button)
        for (let j = 0; j < cols.length - 1; j++) {
            let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, ' ').replace(/\s+/g, ' ').trim();
            data = data.replace(/"/g, '""');
            row.push('"' + data + '"');
        }
        csv.push(row.join(','));
    }

    const csvFile = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const downloadLink = document.createElement('a');
    downloadLink.download = "Salary_Register_<?= $month ?>.csv";
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}

// Salary Payment Modal and API Logic
let currentActivePaymentEmp = null;

function openPaymentModal(emp) {
    if (!emp) return;
    currentActivePaymentEmp = emp;
    document.getElementById('payUserId').value = emp.user_id;
    document.getElementById('payMonth').value = '<?= htmlspecialchars($month) ?>';
    document.getElementById('payBaseSalary').value = emp.base_salary || 0;
    document.getElementById('payTotalCutDays').value = emp.total_cut_days || 0;
    document.getElementById('payDeductionAmount').value = emp.deduction_amount || 0;
    document.getElementById('payNetSalary').value = emp.net_salary || 0;

    document.getElementById('payEmpName').innerText = emp.name;
    document.getElementById('payEmpCode').innerText = (emp.employee_code || '') + ' • ' + (emp.department || 'Staff');
    document.getElementById('payNetSalaryText').innerText = '₹' + Number(emp.net_salary || 0).toLocaleString('en-IN', {minimumFractionDigits: 2});
    
    // Amount to pay defaults to calculated net salary (rounded)
    document.getElementById('payPaidAmount').value = Math.round(Number(emp.net_salary || 0));
    
    // Date defaults to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('payDate').value = today;
    document.getElementById('payMethod').value = 'Bank Transfer';
    document.getElementById('payReference').value = '';
    document.getElementById('payRemarks').value = '';

    document.getElementById('salaryPaymentModal').style.display = 'flex';
}

function closePaymentModal() {
    document.getElementById('salaryPaymentModal').style.display = 'none';
}

async function submitSalaryPayment(e) {
    e.preventDefault();
    const btn = document.getElementById('savePaymentBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';

    const payload = {
        user_id: parseInt(document.getElementById('payUserId').value, 10),
        month: document.getElementById('payMonth').value,
        base_salary: parseFloat(document.getElementById('payBaseSalary').value) || 0,
        total_cut_days: parseInt(document.getElementById('payTotalCutDays').value, 10) || 0,
        deduction_amount: parseFloat(document.getElementById('payDeductionAmount').value) || 0,
        net_salary: parseFloat(document.getElementById('payNetSalary').value) || 0,
        paid_amount: parseFloat(document.getElementById('payPaidAmount').value) || 0,
        payment_method: document.getElementById('payMethod').value,
        payment_date: document.getElementById('payDate').value,
        transaction_reference: document.getElementById('payReference').value.trim(),
        remarks: document.getElementById('payRemarks').value.trim()
    };

    try {
        const res = await fetch('<?= htmlspecialchars(($basePath ?? '') . '/api/salary/record-payment') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
            alert('Salary payment successfully record ho gayi hai!');
            window.location.reload();
        } else {
            alert(data.message || 'Payment record karne me truti aayi.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> Mark as Paid';
        }
    } catch (err) {
        alert('Server communication error: ' + err.message);
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-check"></i> Mark as Paid';
    }
}

function openPaymentInfoModal(emp) {
    if (!emp) return;
    currentActivePaymentEmp = emp;
    const content = document.getElementById('paymentInfoContent');
    const netFormatted = Number(emp.net_salary || 0).toLocaleString('en-IN', {minimumFractionDigits: 2});
    const paidFormatted = Number(emp.paid_amount || emp.net_salary || 0).toLocaleString('en-IN', {minimumFractionDigits: 2});

    content.innerHTML = `
        <div style="background: rgba(255,255,255,0.03); border-radius: 10px; padding: 14px; margin-bottom: 14px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <h4 style="margin: 0; color: #fff; font-size: 1.1rem;">${escapeSalHtml(emp.name)}</h4>
                    <span style="color: #38bdf8; font-size: 0.82rem; font-weight: 600;">${escapeSalHtml(emp.employee_code)} • ${escapeSalHtml(emp.department || 'Staff')}</span>
                </div>
                <span class="badge" style="background: rgba(16, 185, 129, 0.2); color: #10b981; font-weight: 700; padding: 4px 10px; border-radius: 6px; border: 1px solid rgba(16, 185, 129, 0.4);">
                    <i class="fa-solid fa-circle-check"></i> PAID
                </span>
            </div>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
            <tbody>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                    <td style="padding: 9px 0; color: #94a3b8;">Pay Month:</td>
                    <td style="padding: 9px 0; text-align: right; color: #fff; font-weight: 600;"><?= htmlspecialchars($monthLabel) ?> (<code><?= htmlspecialchars($month) ?></code>)</td>
                </tr>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                    <td style="padding: 9px 0; color: #94a3b8;">Net Payable Salary:</td>
                    <td style="padding: 9px 0; text-align: right; color: #cbd5e1; font-weight: 600;">₹${netFormatted}</td>
                </tr>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                    <td style="padding: 9px 0; color: #94a3b8;">Paid Amount:</td>
                    <td style="padding: 9px 0; text-align: right; color: #10b981; font-weight: 800; font-size: 1.15rem;">₹${paidFormatted}</td>
                </tr>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                    <td style="padding: 9px 0; color: #94a3b8;">Payment Date:</td>
                    <td style="padding: 9px 0; text-align: right; color: #fff; font-weight: 600;">${emp.payment_date || 'N/A'}</td>
                </tr>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                    <td style="padding: 9px 0; color: #94a3b8;">Payment Mode:</td>
                    <td style="padding: 9px 0; text-align: right; color: #38bdf8; font-weight: 600;">${escapeSalHtml(emp.payment_method || 'Bank Transfer')}</td>
                </tr>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.06);">
                    <td style="padding: 9px 0; color: #94a3b8;">Reference / UTR:</td>
                    <td style="padding: 9px 0; text-align: right; color: #fff; font-family: monospace;">${escapeSalHtml(emp.transaction_reference || 'N/A')}</td>
                </tr>
                <tr>
                    <td style="padding: 9px 0; color: #94a3b8;">Remarks:</td>
                    <td style="padding: 9px 0; text-align: right; color: #cbd5e1; font-style: italic;">${escapeSalHtml(emp.payment_remarks || 'None')}</td>
                </tr>
            </tbody>
        </table>
    `;

    document.getElementById('salaryPaymentInfoModal').style.display = 'flex';
}

function closePaymentInfoModal() {
    document.getElementById('salaryPaymentInfoModal').style.display = 'none';
}

async function confirmRevertSalaryPayment() {
    if (!currentActivePaymentEmp) return;
    const emp = currentActivePaymentEmp;
    if (!confirm(`Kya aap sach me ${emp.name} ka payment record revert karke ise Unpaid karna chahte hain?`)) {
        return;
    }

    const btn = document.getElementById('revertPaymentBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Reverting...';

    try {
        const res = await fetch('<?= htmlspecialchars(($basePath ?? '') . '/api/salary/revert-payment') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                user_id: parseInt(emp.user_id, 10),
                month: '<?= htmlspecialchars($month) ?>'
            })
        });
        const data = await res.json();
        if (data.success) {
            alert('Payment revert ho gayi hai, employee status ab Unpaid hai.');
            window.location.reload();
        } else {
            alert(data.message || 'Revert karne me truti aayi.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-rotate-left"></i> Revert to Unpaid';
        }
    } catch (err) {
        alert('Server communication error: ' + err.message);
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-rotate-left"></i> Revert to Unpaid';
    }
}
</script>
