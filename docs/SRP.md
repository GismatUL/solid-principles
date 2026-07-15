# Single Responsibility Principle (SRP)

## Definition

A class should have only one reason to change.

## Problem

The bad example violates SRP because it mixes several responsibilities in one class:
- user persistence
- email notifications
- report generation

This makes the class harder to understand, test, and maintain.

## Bad Example

The bad implementation in src/SRP/Bad/UserRegistration.php handles registration, persistence, email sending, and reporting at once.

### Issues

- High coupling
- Hard to test
- Difficult to maintain
- Multiple reasons to change

---

## Good Example

The good implementation splits responsibilities into focused classes:
- UserRepository for persistence
- EmailService for notifications
- ReportService for reporting

This keeps each class focused and easier to evolve independently.

## Key Takeaways

- Keep each class focused on one responsibility.
- Separate concerns to improve readability.
- Make classes easier to test and maintain.

## Before vs After

| Bad | Good |
|------|------|
| Multiple responsibilities | Single responsibility |
| High coupling | Low coupling |
| Hard to test | Easy to test |
| Difficult to extend | Easy to extend |
