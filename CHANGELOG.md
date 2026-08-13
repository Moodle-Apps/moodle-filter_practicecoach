# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [1.0.0] - 2026-08-13

### Added

- Initial release: embeds the Practice Coach widgets full width in
  course content via the tags `{pc_generator}`, `{pc_advisor}` and
  `{pc_ranking}`.
- Tags render as nothing when the matching block is not installed or
  the viewer lacks the block's use capability.
- Filter enabled globally on installation.
- PHPUnit and Behat coverage.
