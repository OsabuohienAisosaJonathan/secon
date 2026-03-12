<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Report - SECON</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .logo { max-height: 80px; margin-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; text-transform: uppercase; }
        .subtitle { font-size: 14px; color: #666; }
        table { w-full; margin-top: 20px; border-collapse: collapse; width: 100%; font-size: 12px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .status-admitted { color: green; font-weight: bold; }
        .status-rejected { color: red; font-weight: bold; }
        .status-pending { color: orange; font-weight: bold; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.history.back()">Back</button>
        <button onclick="window.print()">Print / Save PDF</button>
    </div>

    <div class="header">
        <?php if ($schoolInfo && !empty($schoolInfo['logo'])): ?>
            <img src="<?= BASE_URL ?>/<?php echo htmlspecialchars($schoolInfo['logo']); ?>" alt="School Logo" class="logo">
            <div class="title"><?php echo htmlspecialchars($schoolInfo['name']); ?></div>
        <?php else: ?>
            <div class="title">Secondary School Admission Report</div>
            <?php if ($schoolInfo): ?>
                <div class="title" style="font-size: 18px; margin-top: 5px;"><?php echo htmlspecialchars($schoolInfo['name']); ?></div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="subtitle">Generated on <?php echo date('F d, Y h:i A'); ?></div>
        <div class="subtitle">Criteria: Status=<?php echo ucfirst($status); ?>, LGA=<?php echo empty($lga) ? 'All' : htmlspecialchars($lga); ?></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Phone</th>
                <th>LGA</th>
                <th>School Applied</th>
                <th>Choice</th>
                <th>Score</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['Student_Name']); ?></td>
                <td><?php echo htmlspecialchars($row['Phone']); ?></td>
                <td><?php echo htmlspecialchars($row['LGA']); ?></td>
                <td><?php echo htmlspecialchars($row['School_Applied']); ?></td>
                <td><?php echo $row['Choice'] == '1' ? '1st' : '2nd'; ?></td>
                <td><?php echo $row['Score']; ?></td>
                <td class="status-<?php echo strtolower($row['Status']); ?>"><?php echo ucfirst($row['Status']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
