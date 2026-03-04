<?php
/**
 * Array Activity 2: Find the Largest Element in an Array
 * Finds and outputs the largest number in an array.
 */

$calculated = false;
$numbers = [23, 45, 67, 12, 78, 34, 90, 56];
$largest = 0;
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

    $calculated = true;

    // Step 2: Initialize the largest number
    $largest = $numbers[0];

    $steps[] = [
        'number' => $numbers[0],
        'action' => 'Initial value',
        'largest' => $largest,
        'changed' => true
    ];

    // Step 3: Use foreach loop to find the largest number
    foreach ($numbers as $index => $number) {
        if ($index === 0) continue;

        $changed = false;
        if ($number > $largest) {
            $largest = $number;
            $changed = true;
            $action = "$number > {$steps[count($steps) - 1]['largest']} → New largest!";
        } else {
            $action = "$number ≤ $largest → No change";
        }

        $steps[] = [
            'number' => $number,
            'action' => $action,
            'largest' => $largest,
            'changed' => $changed
        ];
    }

    // Also find smallest for bonus stats
    $smallest = min($numbers);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Largest Element - Array Activity 2</title>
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

        <div class="activity-header largest-page">
            <h1><i class="fas fa-trophy"></i> Find the Largest Element</h1>
            <p>Find the largest number in an array using a loop with comparison tracking</p>
        </div>

        <div class="form-container">
            <div class="array-display">
                <h4><i class="fas fa-list"></i> Current Array</h4>
                <div class="array-elements">
                    <?php foreach ($numbers as $num): ?>
                        <span class="array-element largest-el"><?php echo $num; ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

            <form method="POST" action="" id="largestForm">
                <div class="form-group">
                    <label for="array_option">
                        <i class="fas fa-cog"></i> Choose Array Option:
                    </label>
                    <select id="array_option" class="form-control" onchange="toggleCustomInput()">
                        <option value="default">Use Default Array [23, 45, 67, 12, 78, 34, 90, 56]</option>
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
                        placeholder="e.g. 23, 45, 67, 12, 78, 34, 90, 56"
                    >
                    <small class="form-hint">
                        <i class="fas fa-info-circle"></i> Enter at least 2 integers separated by commas
                    </small>
                </div>

                <button type="submit" class="btn-generate largest-btn" id="submitBtn">
                    <i class="fas fa-search"></i>
                    <span>Find Largest Element</span>
                </button>
            </form>
        </div>

        <?php if ($calculated): ?>
        <!-- Step-by-Step Results -->
        <div class="results-container">
            <div class="results-header">
                <h3><i class="fas fa-list-ol"></i> Comparison Steps</h3>
                <div class="header-line largest-line"></div>
            </div>

            <p style="text-align:center; margin-bottom:1.5rem; color:#636e72; font-weight:500;">
                <i class="fas fa-info-circle"></i> Comparing each element to find the largest:
            </p>

            <div class="steps-list">
                <?php foreach ($steps as $index => $step): ?>
                    <div class="step-row largest-row" style="--delay: <?php echo $index; ?>;">
                        <span class="step-badge largest-badge"><?php echo $step['number']; ?></span>
                        <span class="step-label"><?php echo $step['action']; ?></span>
                        <span class="step-value largest-val">
                            <?php if ($step['changed']): ?>
                                <i class="fas fa-arrow-up" style="color:#fd79a8;"></i>
                            <?php else: ?>
                                <i class="fas fa-minus" style="color:#636e72;"></i>
                            <?php endif; ?>
                            Largest: <strong><?php echo $step['largest']; ?></strong>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="total-result largest-result">
                <i class="fas fa-crown"></i>
                The largest number in the array is: <strong><?php echo $largest; ?></strong>
            </div>
        </div>

        <!-- Array Visual Highlight -->
        <div class="results-container">
            <div class="results-header">
                <h3><i class="fas fa-eye"></i> Visual Highlight</h3>
            </div>
            <div class="array-display" style="background: white;">
                <div class="array-elements">
                    <?php foreach ($numbers as $num): ?>
                        <?php if ($num === $largest): ?>
                            <span class="array-element" style="background: linear-gradient(135deg, #fd79a8, #e84393); transform: scale(1.2); box-shadow: 0 4px 15px rgba(253,121,168,0.4);">
                                <i class="fas fa-crown" style="margin-right:4px; font-size:0.7rem;"></i><?php echo $num; ?>
                            </span>
                        <?php else: ?>
                            <span class="array-element largest-el" style="opacity: 0.5;"><?php echo $num; ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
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
                    <i class="fas fa-file-code"></i> largest_element.php
                </div>
<pre><code><span class="code-tag">&lt;?php</span>
<span class="code-comment">// Step 1: Create an array of integers</span>
<span class="code-var">$numbers</span> = [<?php echo implode(', ', $numbers); ?>];

<span class="code-comment">// Step 2: Initialize the largest number</span>
<span class="code-var">$largest</span> = <span class="code-var">$numbers</span>[<span class="code-num">0</span>];

<span class="code-comment">// Step 3: Use foreach loop to find the largest number</span>
<span class="code-keyword">foreach</span> (<span class="code-var">$numbers</span> <span class="code-keyword">as</span> <span class="code-var">$number</span>) {
    <span class="code-keyword">if</span> (<span class="code-var">$number</span> > <span class="code-var">$largest</span>) {
        <span class="code-var">$largest</span> = <span class="code-var">$number</span>;
    }
}

<span class="code-comment">// Step 4: Output the largest number</span>
<span class="code-keyword">echo</span> <span class="code-string">"The largest number in the array is: $largest\n"</span>;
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
                    <i class="fas fa-arrow-up"></i>
                    <h4>Largest</h4>
                    <p><?php echo $largest; ?></p>
                    <small>maximum</small>
                </div>
                <div class="stat-card">
                    <i class="fas fa-arrow-down"></i>
                    <h4>Smallest</h4>
                    <p><?php echo $smallest; ?></p>
                    <small>minimum</small>
                </div>
                <div class="stat-card">
                    <i class="fas fa-arrows-alt-v"></i>
                    <h4>Range</h4>
                    <p><?php echo $largest - $smallest; ?></p>
                    <small>max - min</small>
                </div>
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <h4>Average</h4>
                    <p><?php echo round(array_sum($numbers) / count($numbers), 1); ?></p>
                    <small>mean</small>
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

        document.getElementById('largestForm').addEventListener('submit', function(e) {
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

            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Searching...</span>';
        });
    </script>
</body>
</html>
