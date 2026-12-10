# Todo keys

Every todo has a key such as `OMN-00042`: the prefix of its space, a dash, and its number in that space, padded with zeros.

## Rules

- **Generated in application code.** No auto-increment, sequence, trigger or stored procedure is involved. (Primary keys are ordinary identity columns. They are internal and never shown.)
- **The prefix and the padding come from configuration.** `TODO_KEY_DEFAULT_PREFIX` (default `ZEN`) is the prefix of the space created at registration. `TODO_KEY_DIGITS` (default `5`) is the padding. Other spaces get the prefix the user picks.
- **Sequential per space**: `OMN-00001`, `OMN-00002`, … The numbers of different spaces are independent.
- **Unique and never reused.** A deleted todo's key is not handed out again, and neither is a deleted space's prefix.
- **Never truncated.** After `ZEN-99999` comes `ZEN-100000`: the padding is a minimum width, not a limit.

## Prefixes

- 2–10 characters, letters A–Z and digits, starting with a letter (`^[A-Z][A-Z0-9]{1,9}$`). Input is upper-cased.
- **Unique per user**, including the user's deleted spaces. Two different users can both have `OMN`, because keys are only ever looked up within the owner's spaces.
- **Immutable.** Renaming a space changes its name, never its prefix, so existing keys (and links to them) stay valid.
- The UI checks availability while you type (`GET /spaces/prefix-availability`). The final say is the validator plus a unique index (`space_owner_prefix_unique`), so a race between two tabs ends in a clean 409, never a duplicate.

## How a number is allocated

Each space row has a counter, `last_todo_number`. Creating a todo runs in one transaction:

```sql
UPDATE space SET last_todo_number = last_todo_number + 1 WHERE id = :space RETURNING last_todo_number;
INSERT INTO todo (space_id, number, "key", ...) VALUES (:space, :number, 'OMN-00042', ...);
```

- The `UPDATE … RETURNING` increments and reads in one statement. PostgreSQL holds the row lock until commit, so two concurrent requests for the same space queue up and get different numbers. Different spaces don't block each other.
- If the insert fails, the transaction rolls back together with the increment, so no number is lost or burned.
- The counter only grows. Deleting todos (soft delete) never decreases it, which is what makes keys never reused, even after the last todo is deleted.
- Unique indexes `(space_id, number)` and `(space_id, "key")` are the safety net under the logic.

Why not `MAX(number) + 1`? It needs a lock or a retry loop to be correct under concurrency, and it would reuse the number of a deleted last todo.

## In code

- `TodoKeyFormatter`: `format('OMN', 42)` → `OMN-00042`, and `parse('omn-00042')` → `['prefix' => 'OMN', 'number' => 42]`.
- `SpaceRepository::allocateTodoNumber()`: the `UPDATE … RETURNING`.
- `TodoBusiness::create()`: the transaction.
- Tests: `tests/Unit/Business/Todo/TodoKeyFormatterTest.php` and `tests/Functional/Todo/TodoKeyTest.php` (sequence, per-space counters, no reuse after delete, overflow past the padding).
