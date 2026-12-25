#!/usr/bin/env bash
set -euo pipefail

repo_root=$(git rev-parse --show-toplevel 2>/dev/null) || {
    printf 'Error: run this script from inside the Git repository.\n' >&2
    exit 1
}
cd "$repo_root"

step=${1:-}
if [[ -z "$step" ]]; then
    printf '%s\n' \
        'Choose a commit step:' \
        '  2) feat: add raw data and constants' \
        '  3) feat: add calculations and receipt' \
        '  4) refactor: split config data logic view' \
        '  5) docs/test: add manual test evidence' \
        'Step 1 (basic file) is already committed.'
    read -r -p 'Step [2-5]: ' step
fi

case "$step" in
    2)
        commit_message='feat: add raw data and constants'
        paths=(.gitignore config/constants.php data/smartcafe-data.php)
        ;;
    3)
        commit_message='feat: add calculations and receipt'
        paths=(src/smartcafe.php views/receipt.php)
        ;;
    4)
        commit_message='refactor: split config data logic view'
        paths=(index.php)
        ;;
    5)
        commit_message='docs/test: add manual test evidence'
        paths=(docs scripts/commit-step.sh)
        ;;
    *)
        printf 'Error: choose a step from 2 to 5.\n' >&2
        exit 1
        ;;
esac

is_allowed_staged_path() {
    local staged_path=$1
    case "$step:$staged_path" in
        2:.gitignore|2:config/constants.php|2:data/smartcafe-data.php) return 0 ;;
        3:src/smartcafe.php|3:views/receipt.php) return 0 ;;
        4:index.php) return 0 ;;
        5:docs/*|5:scripts/commit-step.sh) return 0 ;;
        *) return 1 ;;
    esac
}

while IFS= read -r staged_path; do
    [[ -z "$staged_path" ]] && continue
    if ! is_allowed_staged_path "$staged_path"; then
        printf 'Error: staged file is outside step %s: %s\n' "$step" "$staged_path" >&2
        printf 'Commit or unstage it separately, then retry. Nothing was committed.\n' >&2
        exit 1
    fi
done < <(git diff --cached --name-only)

git add -- "${paths[@]}"

if git diff --cached --quiet; then
    printf 'Error: no staged changes for step %s.\n' "$step" >&2
    exit 1
fi

git diff --cached --check
printf '\nChanges included in this commit:\n'
git diff --cached --stat
printf '\n'
git commit -m "$commit_message"
