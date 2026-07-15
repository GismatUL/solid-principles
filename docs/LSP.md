# Liskov Substitution Principle (LSP)

## Definition

Subtypes must be substitutable for their base types without breaking the program.

## Problem

The bad example makes a Penguin behave as a Bird, but it cannot actually fly. This violates the expectations of the base type.

## Bad Example

The implementation in src/LSP/Bad/Bird.php uses inheritance in a way that breaks the contract of the base class.

### Issues

- Invalid inheritance assumptions
- Unexpected runtime exceptions
- Broken substitutability

---

## Good Example

The good implementation uses a more accurate abstraction, so different behaviors can be represented without violating expectations.

## Key Takeaways

- Inheritance should preserve behavior expectations.
- Avoid creating subtypes that contradict their parent contract.
- Favor correct abstractions over convenient inheritance.

## Before vs After

| Bad | Good |
|------|------|
| Broken subtype behavior | Compatible subtype behavior |
| Unexpected exceptions | Predictable behavior |
| Weak abstraction | Stronger abstraction |
| Hard to reason about | Easier to reason about |
