# Open/Closed Principle (OCP)

## Definition

Software entities should be open for extension but closed for modification.

## Problem

The bad example uses a single processor class that changes its behavior with conditional logic. Adding a new payment method requires editing the same class.

## Bad Example

The implementation in src/OCP/Bad/PaymentProcessor.php hard-codes payment behavior inside one method.

### Issues

- Tight coupling to specific payment types
- Difficult to extend
- Frequent changes to the same class

---

## Good Example

The good implementation introduces a payment abstraction and lets each payment method implement its own behavior. New payment types can be added without changing the processor itself.

## Key Takeaways

- Design for extension.
- Prefer abstractions over hard-coded branching.
- Keep stable code from changing unnecessarily.

## Before vs After

| Bad | Good |
|------|------|
| Hard-coded branches | Extensible abstractions |
| Changes for each new type | New types without modifying core logic |
| Tight coupling | Loose coupling |
| Hard to extend | Easy to extend |
