<?php
$score = filter_input(INPUT_GET, 'score', FILTER_VALIDATE_INT);
$score = $score ?? null;

function letter_grade_basic(?int $s): ?string {
  if ($s === null || $s < 0 || $s > 100) return null;
  if ($s >= 90) return 'A';
  if ($s >= 80) return 'B';
  if ($s >= 70) return 'C';
  if ($s >= 60) return 'D';
  return 'F';
}

function letter_grade_plus(?int $s): ?string {
  if ($s === null || $s < 0 || $s > 100) return null;
  $bands = [
    ['min'=>97,'grade'=>'A+'], ['min'=>93,'grade'=>'A'],  ['min'=>90,'grade'=>'A-'],
    ['min'=>87,'grade'=>'B+'], ['min'=>83,'grade'=>'B'],  ['min'=>80,'grade'=>'B-'],
    ['min'=>77,'grade'=>'C+'], ['min'=>73,'grade'=>'C'],  ['min'=>70,'grade'=>'C-'],
    ['min'=>67,'grade'=>'D+'], ['min'=>63,'grade'=>'D'],  ['min'=>60,'grade'=>'D-'],
    ['min'=>0, 'grade'=>'F'],
  ];
  foreach ($bands as $b) {
    if ($s >= $b['min']) return $b['grade'];
  }
  return null;
}

function remarks_for(string $lg): string {
  switch ($lg[0]) {
    case 'A': return 'Excellent work. Keep it up!';
    case 'B': return 'Good job. There is room to reach A.';
    case 'C': return 'Fair. Review key concepts to improve.';
    case 'D': return 'Passing, but consider extra practice.';
    default:  return 'Consider office hours for support.';
  }
}

$grade_basic = letter_grade_basic($score);
$grade = letter_grade_plus($score);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Grade Calculator</title></head>
<body>
<h1>Grade Calculator</h1>
<form>
  <label>Score (0-100):
    <input name="score" type="number" min="0" max="100"
      value="<?= htmlspecialchars($score !== null ? (string)$score : '') ?>">
  </label>
  <button>Compute</button>
</form>

<?php if ($score === null): ?>
  <p>Enter a score to see the letter grade.</p>
<?php elseif ($grade_basic === null): ?>
  <p>Invalid score. Please enter 0-100.</p>
<?php else: ?>
  <p>Your grade is <strong><?= $grade ?></strong> (basic scale: <?= $grade_basic ?>).</p>
  <p><?= remarks_for($grade) ?></p>
  <?php if ($grade[0] === 'F'): ?>
    <p>Consider office hours for support.</p>
  <?php endif; ?>
<?php endif; ?>
</body>
</html>
