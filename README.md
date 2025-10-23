# Lab: PHP Expressions and Control Flow (lab4)

## Structure
```
lab4/
  01_expressions.php
  02_branching.php
  03_loops.php
  04_grade_form/
    index.php
  05_toolkit/
    index.php
  README.md
```

## How to Run
- CLI checks (parts 1-3): `php lab4/01_expressions.php`, `php lab4/02_branching.php`, `php lab4/03_loops.php`
- Web parts (4-5): from the project root, run:
  ```bash
  php -S localhost:8000
  ```
  Then open:
  - `http://localhost:8000/lab4/04_grade_form/`
  - `http://localhost:8000/lab4/05_toolkit/?view=times`

## Samples
- Branching: `http://localhost:8000/lab4/02_branching.php?role=editor&day=Sun&code=404&lang=fr`
- Grade form: `?score=95`, `?score=82`, `?score=-1`, `?score=hello`
- Toolkit stats: `http://localhost:8000/lab4/05_toolkit/?view=stats&nums=1,2,3,10,-4`

## Notes: `==` vs `===`
- `==` performs type juggling (`"0" == false` is `true`).
- `===` is strict: compares both value and type (`"0" === false` is `false`).
Prefer `===` to avoid unintended coercions, especially with user input and conditionals.
