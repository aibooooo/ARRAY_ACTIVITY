<?php
/**
 * Array Activity 1: Sum of Array Elements
 * Calculates and outputs the sum of all elements in an array.
 */

$sum_calculated = false;
$numbers = [5, 10, 15, 20, 25];
$sum = 0;
$steps = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Allow custom array input
    if (isset($_POST['custom_array']) && !empty(trim($_POST['custom_array']))) {
        $custom_input = $_POST['custom_array'];
        $parsed = array_filter(array_map('trim', explode(',', $custom_input)), function($v) {
            return is_numeric($v);
        });
        if (!empty($parsed)) {
            $numbers = array_map('intval', $parsed);
        }
    }

    $sum_calculated = true;

    // Step 3: Use foreach loop to calculate the sum
    foreach ($numbers as $number) {
        $sum += $number;
        $steps[] = [
            'number' => $number,
            'current_sum' => $sum
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sum of Array Elements - Array Activity 1</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="activity-container">
        <a href="index.html" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Dashboard</span>
        </a>

        <div class="activity-header sum-page">
            <h1><i class="fas fa-plus-circle"></i> Sum of Array Elements</h1>
            <p>Calculate the total sum of an array step-by-step using a PHP foreach loop</p>
        </div>

        <div class="form-container">
            <div class="array-display">
                <h4><i class="fas fa-list"></i> Current Array</h4>
                <div class="array-elements">
                    <?php foreach ($numbers as $num): ?>
                        <span class="array-element sum-el"><?php echo $num; ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

            <form method="POST" action="" id="sumForm">
                <div class="form-group">
                    <label for="array_option">
                        <i class="fas fa-cog"></i> Choose Array Option:
                    </label>
                    <select id="array_option" class="form-control" onchange="toggleCustomInput()">
                        <option value="default">Use Default Array [5, 10, 15, 20, 25]</option>
                        <option value="custom">Enter Custom Array</option>
                    </select>
                </div>

                <div class="form-group" id="custom-input" style="display: none;">
                    <label for="custom_array">
                        <i class="fas fa-edit"></i> Enter numbers separated by commas:
                    </label>
                    <input 
                        type="text" 
                        id="custom_array" 
                        name="custom_array" 
                        class="form-control"
                        placeholder="e.g. 5, 10, 15, 20, 25"
                    >
                    <small class="form-hint">
                        <i class="fas fa-info-circle"></i> Enter integers separated by commas
                    </small>
                </div>

                <button type="submit" class="btn-generate sum-btn" id="submitBtn">
                    <i class="fas fa-calculator"></i>
                    <span>Calculate Sum</span>
                </button>
            </form>
        </div>

        <?php if ($sum_calculated): ?>
        <!-- Step-by-Step Results -->
        <div class="results-container">
            <div class="results-header">
                <h3><i class="fas fa-list-ol"></i> Step-by-Step Calculation</h3>
                <div class="header-line sum-line"></div>
            </div>

            <p style="text-align:center; margin-bottom:1.5rem; color:#636e72; font-weight:500;">
                <i class="fas fa-info-circle"></i> Adding each element of the array one by one:
            </p>

            <div class="steps-list">
                <?php foreach ($steps as $index => $step): ?>
                    <div class="step-row sum-row" style="--delay: <?php echo $index; ?>;">
                        <span class="step-badge sum-badge"><?php echo $step['number']; ?></span>
                        <span class="step-label">added to sum</span>
                        <span class="step-value sum-val">Current sum: <strong><?php echo $step['current_sum']; ?></strong></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="total-result sum-result">
                <i class="fas fa-trophy"></i>
                The sum of the array is: <strong><?php echo $sum; ?></strong>
            </div>
        </div>

        <!-- Code Display -->
        <div class="results-container">
            <div class="results-header">
                <h3><i class="fas fa-code"></i> PHP Code</h3>
            </div>
            <div class="code-block">
                <div class="code-header">
                    <div class="code-dots"><span></span><span></span><span></span></div>
                    <i class="fas fa-file-code"></i> sum_array.php
                </div>
<pre><code><span class="code-tag">&lt;?php</span>
<span class="code-comment">// Step 1: Create an array of integers</span>
<span class="code-var">$numbers</span> = [<?php echo implode(', ', $numbers); ?>];

<span class="code-comment">// Step 2: Initialize sum variable</span>
<span class="code-var">$sum</span> = <span class="code-num">0</span>;

<span class="code-comment">// Step 3: Use foreach loop to calculate the sum</span>
<span class="code-keyword">foreach</span> (<span class="code-var">$numbers</span> <span class="code-keyword">as</span> <span class="code-var">$number</span>) {
    <span class="code-var">$sum</span> += <span class="code-var">$number</span>;
}

<span class="code-comment">// Step 4: Output the sum</span>
<span class="code-keyword">echo</span> <span class="code-string">"The sum of the array is: $sum\n"</span>;
<span class="code-tag">?&gt;</span></code></pre>
            </div>
        </div>

        <!-- Statistics -->
        <div class="results-container">
            <div class="results-header">
                <h3><i class="fas fa-chart-bar"></i> Array Statistics</h3>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-list-ol"></i>
                    <h4>Elements</h4>
                    <p><?php echo count($numbers); ?></p>
                    <small>total items</small>
                </div>
                <div class="stat-card">
                    <i class="fas fa-calculator"></i>
                    <h4>Total Sum</h4>
                    <p><?php echo $sum; ?></p>
                    <small>combined</small>
                </div>
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <h4>Average</h4>
                    <p><?php echo count($numbers) > 0 ? round($sum / count($numbers), 2) : 0; ?></p>
                    <small>per element</small>
                </div>
                <div class="stat-card">
                    <i class="fas fa-arrow-up"></i>
                    <h4>Max Value</h4>
                    <p><?php echo !empty($numbers) ? max($numbers) : 0; ?></p>
                    <small>highest</small>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script>
        function toggleCustomInput() {
            var select = document.getElementById('array_option');
            var customInput = document.getElementById('custom-input');
            var customField = document.getElementById('custom_array');

            if (select.value === 'custom') {
                customInput.style.display = 'block';
                customField.required = true;
            } else {
                customInput.style.display = 'none';
                customField.required = false;
                customField.value = '';
            }
        }

        document.getElementById('sumForm').addEventListener('submit', function(e) {
            var select = document.getElementById('array_option');
            var customInput = document.getElementById('custom_array');
            var btn = document.getElementById('submitBtn');

            if (select.value === 'custom') {
                var val = customInput.value.trim();
                if (val === '' || !/^[\d\s,\-]+$/.test(val)) {
                    e.preventDefault();
                    customInput.style.borderColor = '#d63031';
                    customInput.style.boxShadow = '0 0 0 4px rgba(214,48,49,0.15)';
                    customInput.focus();
                    setTimeout(function() {
                        customInput.style.borderColor = '#e9ecef';
                        customInput.style.boxShadow = 'none';
                    }, 2000);
                    return;
                }
            }

            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Calculating...</span>';
        });
    </script>
</body>
</html>
