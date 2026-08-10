<!--
Author: Ramesh Dhayal
Email: rameshdhayal786@gmail.com
-->
# Contributing to Magento 2 Admin Login History

Thank you for your interest in contributing! We welcome bug reports, feature requests, and pull requests.

## Reporting Issues

### Bug Reports

Please include:
1. **Magento version** (e.g., 2.4.6)
2. **PHP version** (e.g., 8.2)
3. **Steps to reproduce** the bug
4. **Expected behavior**
5. **Actual behavior**
6. **Error logs** (if applicable)

### Feature Requests

Describe:
1. **What problem does this solve?**
2. **Use case** - Why would someone need this?
3. **Implementation ideas** (optional)

## Pull Requests

1. **Fork** the repository
2. **Create a branch** for your feature: `git checkout -b feature/my-feature`
3. **Make your changes** with clear commit messages
4. **Test thoroughly** on Magento 2.4.x
5. **Submit a PR** with a description of changes

### Code Style

- Follow PSR-12 coding standards
- Use Magento 2 best practices
- Add docblocks to all classes and methods
- Keep methods focused and testable

### Commit Messages

Use clear, descriptive commit messages:
```
Fix: Correct IP detection for CloudFlare proxies
Feature: Add email alerts for brute-force attempts
Docs: Update README with API examples
```

## Testing Your Changes

Before submitting a PR:

```bash
# Verify module structure
find . -name "*.php" | xargs php -l

# Test in Magento 2.4.x environment
php bin/magento setup:upgrade
php bin/magento cache:clean

# Manual testing:
# 1. Log in/out of admin multiple times
# 2. Navigate to System > Login History
# 3. Verify all records appear correctly
# 4. Test grid filters
```

## License

By contributing, you agree that your contributions will be licensed under the MIT License.

---

Questions? Open an issue or reach out to rameshdhayal786@gmail.com
