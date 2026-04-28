# Repository Development Workflow

This document outlines the complete workflow for development in the `BridgeHRS` repository.

---

## Part 1: BridgeHRS Repository Development (`BridgeHRS`)

All new features, fixes, and chores for the BridgeHRS must follow this process to ensure stability and traceability.

### 1. Issue & Branch Creation

* All work **must** begin with a new, well-defined issue.
* A new branch **must** be created from the `main` branch for that issue.

### 2. Branch Metadata

For tracking and planning, every issue/branch must have the following information filled out:

* **Priority:** `PO`, `P1`, `P2`
* **Start Date:** The date development begins.
* **Target Date:** The expected completion date.
* **End Date:** The actual date the branch is merged.

### 3. Branch Naming & Commits

We follow the **Angular Conventional Commit** specification. This is mandatory for automated versioning and clear changelogs.

* **Commit Message Format:** `type(scope): subject`
    * **Example:** `feat(auth): add social login component`
    * **Example:** `fix(checkout): resolve payment gateway timeout`
    * **Example:** `chore(build): update webpack config`

### 4. Review & Merge to `main`

1.  When work is complete, create a **Pull Request (PR)** to merge your branch into `main`.
2.  The PR must follow the proper reviewing process:
    * Add one reviewer
    * Reviewer review the PR 
3.  Once approved, the branch is merged (squashed or rebased) into the `main` branch.

---