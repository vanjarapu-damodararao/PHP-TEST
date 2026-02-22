# Evaluation Strategy

## Tech Stack
- **Backend:** Laravel (required)
- **Frontend:** Candidate’s choice — React, Next.js, or Blade

---

## How We Will Be Evaluated

We will score your submission and shortlist candidates based on the following. Use this as a guide to where to focus.

| Area | Weight | What we look at |
|------|--------|------------------|
| **Code structure** | High | Clear folders, separation of concerns, naming, and overall organisation. |
| **Model design & ORM** | High | How you model User, Category, Product, Order, and relationships. Correct and consistent use of Eloquent (relationships, scopes, accessors). |
| **Query optimization** | High | Fewer queries, eager loading, no N+1. APIs should be fast under normal load. |
| **API design & response** | Medium | Consistent, clear JSON; right status codes; sensible payloads for shop and single-product. |
| **Security** | High | JWT implementation (storage, validation, expiry), auth checks on protected data, and safe handling of user/role. |
| **Functionality** | Must-have | All assessment requirements (login, visibility, role-based pricing, shop API, single-product API) working as specified. |

Functionality is a gate; then we rank by the criteria above. Better structure, ORM usage, query optimization, and security lead to a stronger evaluation.

---

*Keep this in mind while building: we use this to filter and rank candidates.*
