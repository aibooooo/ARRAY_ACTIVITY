<?php
/**
 * Array Activity 3: Remove Duplicates from an Array
 * Removes duplicate elements from an array using array_unique().
 */

$calculated = false;
$numbers = [1, 2, 2, 3, 4, 5, 5, 6, 6, 7];
$unique_numbers = [];
$value_counts = [];
$duplicates_removed = 0;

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

    // Step 2: Use array_unique() function to remove duplicates
    $unique_numbers = array_unique($numbers);

    // Step 3: Analyze duplicates
    $value_counts = array_count_values($numbers);
    $duplicates_removed = count($numbers) - count($unique_numbers);

    // Also create a reindexed version
    $reindexed = array_values($unique_numbers);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remove Duplicates - Array Activity 3</title>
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

        <div class="activity-header unique-page">
            <h1><i class="fas fa-filter"></i> Remove Duplicates</h1>
            <p>Remove duplicate elements from an array using PHP's array_unique() function</p>
        </div>

        <div class="form-container">
            <div class="array-display">
                <h4><i class="fas fa-list"></i> Current Array</h4>
                <div class="array-elements">
                    <?php 
                    // Show duplicates visually
                    $seen = [];
                    foreach ($numbers as $num):
                        $is_dup = in_array($num, $seen);
                        $seen[] = $num;
                    ?>
                        <span class="array-element <?php echo $is_dup ? 'duplicate' : 'unique-el'; ?>"><?php echo $num; ?></span>
                    <?php endforeach; ?>
                </div>
                <small class="form-hint" style="margin-top: 0.8rem;">
                    <span style="display:inline-block; width:12px; height:12px; background:#00b894; border-radius:50%; margin-right:4px; vertical-align:middle;"></span> Unique
                    <span style="display:inline-block; width:12px; height:12px; background:#d63031; border-radius:50%; margin-left:12px; margin-right:4px; vertical-align:middle;"></span> Duplicate
                </small>
            </div>

            <form method="POST" action="" id="uniqueForm">
                <div class="form-group">
                    <label for="array_option">
                        <i class="fas fa-cog"></i> Choose Array Option:
                    </label>
                    <select id="array_option" class="form-control" onchange="toggleCustomInput()">
                        <option value="default">Use Default Array [1, 2, 2, 3, 4, 5, 5, 6, 6, 7]</option>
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
                        placeholder="e.g. 1, 2, 2, 3, 4, 5, 5, 6, 6, 7"
                    >
                    <small class="form-hint">
                        <i class="fas fa-info-circle"></i> Include some duplicate values to see the effect
                    </small>
                </div>

                <button type="submit" class="btn-generate unique-btn" id="submitBtn">
                    <i class="fas fa-filter"></i>
                    <span>Remove Duplicates</span>
                </button>
            </form>
        </div>

        <?php if ($calculated): ?>
        <!-- Before & After Visual -->
        <div class="results-container">
            <div class="results-header">
                <h3><i class="fas fa-exchange-alt"></i> Before & After</h3>
                <div class="header-line unique-line"></div>
            </div>

            <div class="unique-visual">
                <div>
                    <h4 style="text-align:center; margin-bottom:0.8rem; color:#d63031;">
                        <i class="fas fa-times-circle"></i> Original (<?php echo count($numbers); ?> items)
                    </h4>
                    <div class="array-group">
                        <?php 
                        $seen2 = [];
                        foreach ($numbers as $num):
                            $is_dup2 = in_array($num, $seen2);
                            $seen2[] = $num;
                        ?>
                            <span class="array-element <?php echo $is_dup2 ? 'duplicate' : 'unique-el'; ?>"><?php echo $num; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="arrow">
                    <i class="fas fa-arrow-right"></i>
                </div>

                <div>
                    <h4 style="text-align:center; margin-bottom:0.8rem; color:#00b894;">
                        <i class="fas fa-check-circle"></i> Unique (<?php echo count($unique_numbers); ?> items)
                    </h4>
                    <div class="array-group">
                        <?php foreach ($unique_numbers as $num): ?>
                            <span class="array-element unique-el"><?php echo $num; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="total-result unique-result">
                <i class="fas fa-check-double"></i>
                Removed <strong><?php echo $duplicates_removed; ?></strong> duplicate element<?php echo $duplicates_removed !== 1 ? 's' : ''; ?>!
            </div>
        </div>

        <!-- Frequency Analysis -->
        <div class="results-container">
            <div class="results-header">
                <h3><i class="fas fa-chart-pie"></i> Frequency Analysis</h3>
            </div>

            <table class="dup-table">
                <thead>
                    <tr>
                        <th>Value</th>
                        <th>Occurrences</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($value_counts as $value => $count): ?>
                        <tr>
                            <td><strong><?php echo $value; ?></strong></td>
                            <td><?php echo $count; ?> time<?php echo $count > 1 ? 's' : ''; ?></td>
                            <td>
                                <?php if ($count > 1): ?>
                                    <span class="badge-dup"><i class="fas fa-copy"></i> Duplicate</span>
                                <?php else: ?>
                                    <span class="badge-unique-tag"><i class="fas fa-check"></i> Unique</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Output Display (matches sample output) -->
        <div class="results-container">
            <div class="results-header">
                <h3><i class="fas fa-terminal"></i> Program Output</h3>
            </div>
            <div class="code-block">
                <div class="code-header">
                    <div class="code-dots"><span></span><span></span><span></span></div>
                    <i class="fas fa-terminal"></i> Output
                </div>
<pre><code>Array with unique elements: <?php 
// Format output exactly like print_r
echo "Array\n(\n";
foreach ($unique_numbers as $key => $val) {
    echo "    [$key] => $val\n";
}
echo ")\n";
?></code></pre>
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
                    <i class="fas fa-file-code"></i> remove_duplicates.php
                </div>
<pre><code><span class="code-tag">&lt;?php</span>
<span class="code-comment">// Step 1: Create an array with duplicate elements</span>
<span class="code-var">$numbers</span> = [<?php echo implode(', ', $numbers); ?>];

<span class="code-comment">// Step 2: Use array_unique() to remove duplicates</span>
<span class="code-var">$unique_numbers</span> = <span class="code-func">array_unique</span>(<span class="code-var">$numbers</span>);

<span class="code-comment">// Step 3: Output the array after removing duplicates</span>
<span class="code-keyword">echo</span> <span class="code-string">"Array with unique elements: "</span>;
<span class="code-func">print_r</span>(<span class="code-var">$unique_numbers</span>);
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
                    <i class="fas fa-list"></i>
                    <h4>Original</h4>
                    <p><?php echo count($numbers); ?></p>
                    <small>total items</small>
                </div>
                <div class="stat-card">
                    <i class="fas fa-check-double"></i>
                    <h4>Unique</h4>
                    <p><?php echo count($unique_numbers); ?></p>
                    <small>distinct values</small>
                </div>
                <div class="stat-card">
                    <i class="fas fa-trash-alt"></i>
                    <h4>Removed</h4>
                    <p><?php echo $duplicates_removed; ?></p>
                    <small>duplicates</small>
                </div>
                <div class="stat-card">
                    <i class="fas fa-percentage"></i>
                    <h4>Duplicate %</h4>
                    <p><?php echo count($numbers) > 0 ? round(($duplicates_removed / count($numbers)) * 100) : 0; ?>%</p>
                    <small>of original</small>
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

        document.getElementById('uniqueForm').addEventListener('submit', function(e) {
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

            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Processing...</span>';
        });
    </script>
</body>
</html>
