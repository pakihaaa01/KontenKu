#!/usr/bin/env python3
import os
import re
import subprocess
from datetime import datetime

try:
    from docx import Document
    from docx.shared import Pt
except Exception as e:
    print("python-docx not installed; script requires python-docx. Install with: pip install python-docx")
    raise

ROOT = os.path.dirname(os.path.dirname(__file__))
PLAN_MD = os.path.join(ROOT, 'tests', 'Unit', 'Triangle_basis_path_plan.md')
TEST_PHP = os.path.join(ROOT, 'tests', 'Unit', 'TriangleClassifierTest.php')
OUT_DOCX = os.path.join(ROOT, 'docs', 'triangle-testing-report.docx')
Pest_BIN = os.path.join(ROOT, 'vendor', 'bin', 'pest')

os.makedirs(os.path.join(ROOT, 'docs'), exist_ok=True)

def add_heading(doc, text, level=1):
    doc.add_heading(text, level=level)


def add_paragraph(doc, text, bold=False):
    p = doc.add_paragraph()
    run = p.add_run(text)
    run.bold = bold
    font = run.font
    font.size = Pt(11)


def read_file_safe(path):
    try:
        with open(path, 'r', encoding='utf-8') as f:
            return f.read()
    except Exception as e:
        return f"Could not read {path}: {e}"


def parse_test_names(php_content):
    # Find lines with it('desc', function
    pattern = re.compile(r"it\(['\"](.*?)['\"],\s*function")
    return pattern.findall(php_content)


def run_pest_tests():
    # Run all unit tests for the triangle classifier for brevity
    cmd = [Pest_BIN, 'tests/Unit/TriangleClassifierTest.php', '-v']
    try:
        proc = subprocess.run(cmd, cwd=ROOT, capture_output=True, text=True, timeout=30)
        return proc.returncode, proc.stdout + '\n' + proc.stderr
    except Exception as e:
        return 1, f"Failed to run pest: {e}"


def main():
    doc = Document()

    # Title
    doc.add_heading('Triangle Classifier Test Report', 0)
    doc.add_paragraph(f'Generated: {datetime.utcnow().isoformat()} UTC')

    # Implementation summary
    add_heading(doc, '1. Implementation summary', level=2)
    impl = read_file_safe(os.path.join(ROOT, 'app', 'Services', 'TriangleClassifier.php'))
    add_paragraph(doc, 'File: app/Services/TriangleClassifier.php')
    doc.add_paragraph(impl[:4000])

    # Test plan
    add_heading(doc, '2. Test Plan (basis-path)', level=2)
    plan = read_file_safe(PLAN_MD)
    for line in plan.splitlines():
        doc.add_paragraph(line)

    # Test cases extracted
    add_heading(doc, '3. Test cases (from test file)', level=2)
    php = read_file_safe(TEST_PHP)
    test_names = parse_test_names(php)
    for idx, name in enumerate(test_names, 1):
        doc.add_paragraph(f'{idx}. {name}')

    # Run tests and include output
    add_heading(doc, '4. Test execution output (pest)', level=2)
    code, output = run_pest_tests()
    doc.add_paragraph(output)

    # Observations and recommended next steps
    add_heading(doc, '5. Observations & Recommendations', level=2)
    add_paragraph(doc, '- All unit tests for TriangleClassifier were run and listed above.')
    add_paragraph(doc, '- To produce an HTML coverage report, enable Xdebug or PCOV and run `vendor/bin/pest --coverage`.')
    add_paragraph(doc, '- Add this docx and the coverage snapshot to your submission artifacts.')

    doc.save(OUT_DOCX)
    print(f'Created {OUT_DOCX}')

if __name__ == '__main__':
    main()
