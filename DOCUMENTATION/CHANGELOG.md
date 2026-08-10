<!--
Author: Ramesh Dhayal
Email: rameshdhayal786@gmail.com
-->
# Changelog

All notable changes to the Magento 2 Admin Login History module will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2024-01-15

### Added
- Initial release of Admin Login History module
- Log all admin login attempts (successful and failed)
- Track IP addresses with proxy/CloudFlare support
- Capture user agent (browser/device information)
- Record failure reasons for failed login attempts
- Admin grid interface with filtering and sorting
- Filterable by username, status, IP address, date range
- Database schema with proper indexing for performance
- ACL permissions for security/admin role restriction
- Comprehensive README with installation and usage instructions
- MIT License
- Contributing guidelines
- Multi-language support (en_US)

### Features
- ✅ Automatic observer-based logging (no manual intervention)
- ✅ IP detection supporting CloudFlare, proxy servers, X-Forwarded-For headers
- ✅ Zero configuration required after installation
- ✅ Extensible architecture for custom checks
- ✅ Database indexes for fast filtering on large datasets
- ✅ Error handling and logging to system.log
- ✅ Brute-force detection ready (queryable API)

### Technical
- Compatible with Magento 2.4.0 - 2.4.7
- PHP 7.4 - 8.3 support
- Adobe Commerce 2024 compatible
- Uses Magento 2 standard patterns (Models, Observers, Grid)
- No external dependencies

---

## Planned Features (Future Releases)

### v2.0.0 (Planned)
- [ ] Email alerts for brute-force attempts
- [ ] Automatic account lockout after X failed attempts
- [ ] Geo-location tracking (IP to country/city)
- [ ] CSV/PDF export functionality
- [ ] Dashboard charts (login trends, failed vs successful)
- [ ] Webhook notifications for security teams
- [ ] Custom retention policy (auto-cleanup of old records)
- [ ] Graphql API for querying login history
- [ ] Admin user lockout/unlock interface

### v1.1.0 (Planned)
- [ ] Spanish translation (es_ES)
- [ ] German translation (de_DE)
- [ ] French translation (fr_FR)
- [ ] Support for Magento Cloud
- [ ] PHPUnit test suite
- [ ] Performance optimizations for large datasets (1M+ records)
- [ ] Admin role activity separation (who viewed what)

---

## Known Issues

None at this time. Please report any issues on GitHub.

---

## Migration Guides

### From v1.0.0 to v2.0.0
No breaking changes expected. Installation will be seamless with `bin/magento setup:upgrade`.

---

## Support

- **Bug Reports**: Create an issue on GitHub
- **Feature Requests**: Create an issue with [FEATURE] tag
- **Security Issues**: Email rameshdhayal786@gmail.com (do not open public issues for security vulnerabilities)

---

## Credits

**Author**: Ramesh Dhayal  
**Company Background**: Enterprise Magento implementations at Schneider Electric, Canon, and other global brands.

---

## License

MIT License - See LICENSE.md for full details.
