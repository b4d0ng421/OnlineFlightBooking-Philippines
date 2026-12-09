<?php
// ===== CUSTOMER STEPS  ->  save as: sub-views/steps.php =====
// Booking progress tracker. Set $el_step (1-5) before calling subview('steps.php').
global $el_step; // subview() includes this inside a function, so reach for the page's value
$el_step = isset($el_step) ? (int) $el_step : 1;
$el_step_labels = ['Search', 'Select flight', 'Passenger', 'Payment', 'Ticket'];
?>
<div class="el-stepsbar">
    <div class="el-container">
        <ol class="el-steps" aria-label="Booking progress">
            <?php foreach ($el_step_labels as $i => $label) {
                $n = $i + 1;
                $cls = $n < $el_step ? 'done' : ($n === $el_step ? 'active' : '');
                ?>
                <li class="<?php echo $cls; ?>"<?php echo $n === $el_step ? ' aria-current="step"' : ''; ?>>
                    <span class="num"><?php echo $n < $el_step ? '<i class="fa fa-check"></i>' : $n; ?></span>
                    <span class="lbl"><?php echo $label; ?></span>
                </li>
            <?php } ?>
        </ol>
    </div>
</div>