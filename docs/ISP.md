# Interface Segregation Principle (ISP)

## Definition

Clients should not be forced to depend on interfaces they do not use.

## Problem

The bad example makes every worker implement methods for work, eating, and sleeping, even when some worker types do not need all of them.

## Bad Example

The implementation in src/ISP/Bad/Worker.php forces unrelated responsibilities onto a single interface.

### Issues

- Fat interfaces
- Unnecessary coupling
- Unclear contracts

---

## Good Example

The good implementation splits responsibilities into smaller interfaces so each class implements only what it actually needs.

## Key Takeaways

- Prefer small, focused interfaces.
- Avoid forcing clients to implement irrelevant methods.
- Keep contracts simple and purposeful.

## Before vs After

| Bad | Good |
|------|------|
| Fat interface | Small focused interfaces |
| Unused methods | Only relevant methods |
| Tight coupling | Looser coupling |
| Confusing contracts | Clear contracts |
