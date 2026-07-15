# Dependency Inversion Principle (DIP)

## Definition

High-level modules should not depend on low-level modules; both should depend on abstractions.

## Problem

The bad example makes the password service directly depend on a concrete database implementation. This couples the service to a specific storage detail.

## Bad Example

The implementation in src/DIP/Bad/PasswordService.php creates a concrete MySQL dependency inside the service itself.

### Issues

- Tight coupling
- Hard to swap implementations
- Less testable

---

## Good Example

The good implementation depends on an abstraction, allowing the service to work with different implementations without changing its core logic.

## Key Takeaways

- Depend on abstractions, not concrete implementations.
- Improve flexibility and testability.
- Make your design easier to evolve.

## Before vs After

| Bad | Good |
|------|------|
| Concrete dependency | Abstract dependency |
| Hard to replace | Easy to replace |
| Tight coupling | Loose coupling |
| Harder to test | Easier to test |
