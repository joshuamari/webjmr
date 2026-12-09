# Changelog

Notable changes to Web JMR.

Newest work sits under **[Unreleased]** until a version is tagged. Dated sections below are notes from before versioning.

---

## [1.5.9] - 2026-12-09

You can now categorize a project in JMC as either KHI Direct or KHI Indirect.

When adding a project, you choose the category. A project from JMC Import is KHI Direct. Projects already in JMC are KHI Direct. The built-in projects, such as Management, Training, and Leave, stay KDT Indirect.

### Added

- **Job Manhour Category** (`JMC/`): when adding a project in JMC, you choose KHI Direct or KHI Indirect. A project brought in through JMC Import is KHI Direct. You can change the category later. The project list shows the category
- **Migration** (`SQL/migrations/20261209_add_khi_indirect.php`): adds `projectstable.fldKHIIndirect`. `0` is KHI Direct and `1` is KHI Indirect. `fldDirect` is unchanged

### Notes

- Run `php SQL/migrations/20261209_add_khi_indirect.php` before using the new category. Existing user projects stay KHI Direct
- Reports still treat every non-default project as direct. JMC Import does not ask for a category, so an imported project is KHI Direct

---

## [1.5.8] - 2026-12-02

Clicking a group row in the Careless Mistakes Report shows that group's employees again.

The report loads the latest styles and scripts instead of a cached copy.

### Fixed

- **Careless Mistakes Report** (`Reports/CarelessMistake/css/careless.css`): clicking a group row opens the employee breakdown. Those rows had stayed hidden after the page styles changed

### Changed

- **Careless Mistakes Report** (`Reports/CarelessMistake/index.php`): the page is served from `index.php`. Styles and scripts use a file-modified timestamp so browsers pick up new files. `index.html` was removed

### Notes

- No migration

---

## [1.5.7] - 2026-11-27

Monthly Individual Report - Advance can filter by BU in Charge and hide Person in Charge. Each Daily Report entry is its own row on the working record.

Accounting Report shows each employee's group and can filter by that group. From September 2026, holiday and rest-day overtime includes every location.

On a workday, Daily Report no longer offers Overtime for KDT, WFH, or HWFH. From September 2026, every location follows the KDT holiday calendar.

### Added

- **Monthly Individual Report - Advance** (`Reports/IndividualReport_new/`): Select BU in Charge filters the working record. The sheet notes show the selected BU in Charge. Exclude PIC Column hides Person in Charge
- **Individual Report:** the old report links to Monthly Individual Report - Advance, and that report links back to the old one
- **Accounting Report** (`Reports/AccountingReport/`): a Group column shows each employee's group. Select Group filters the rows. Totals and Excel export follow the rows that are still visible

### Changed

- **Monthly Individual Report - Advance:** the page title is Monthly Individual Report - Advance. The working record lists each Daily Report entry on its own row. The date, time in, and time out stay on the first row for that day
- **Monthly Individual Report - Advance** (`Reports/IndividualReport_new/js/individual.js`): when Person in Charge is hidden, the description column is 465px. A longer description stays inside that width. With Person in Charge shown, the description column stays 330px, or 147px when the token columns are on
- **Accounting Report:** from September 2026, rest-day and holiday overtime columns count hours for every location. Months before September 2026 still count those hours only for KDT
- **Daily Report** (`DailyReport/js/form.js`, `DailyReport/api/add_entries.php`): on a workday, Overtime is removed from Manhour Type when the location is KDT, WFH, or HWFH. A weekend, a holiday, or a dispatch location still allows Overtime
- **Daily Report** (`DailyReport/api/check_workday.php`): from September 2026, the workday check uses the KDT holiday calendar for every location, including overseas assignments

### Notes

- No migration

---

## [1.5.6] - 2026-11-24

The logo has changed.

Daily Report can log a Planning type of work.

### Added

- **Planning** type of work (`typesofworktable`). The dropdown shows **Plan - Planning** on normal projects. It does not appear for Leave. Checker and automatic hours are unchanged

### Changed

- **Logo**: The logo has changed

### Notes

- Run: `php SQL/migrations/20261124_add_planning_type_of_work.php`
- Safe to run more than once. A Planning row with type 1 is left as-is

---

## [1.5.5] - 2026-11-20

JMC Import now runs in the web app. Open it from the Import link on JMC.

Man-Hour Report unit rates changed from October 2026 onward. The Philippines rate went from 2 to 2.9. The Japan or overseas rate went from 2.85 to 3.5. Reports for September 2026 and earlier keep the previous rates.

### Added

- **JMC** (`JMC/index.php`): the Import button opens web JMC Import at `/jmcimport/`

### Changed

- **Man-Hour Report** (`Reports/MHReport/js/newmain.js`): from October 2026 onward, the Philippines unit rate changed from 2 to 2.9, and the Japan or overseas unit rate changed from 2.85 to 3.5. Reports for September 2026 and earlier still use 2 and 2.85. The billed amount is still total man-hours times that rate

### Notes

- No migration

---

## [Unreleased]

Planning uses the same page shell as Daily Report. Entry forms and save behavior are unchanged.

Daily Report history shows which entry was created, updated, or deleted.

### Added

- **Daily Report** (`DailyReport/services/auditHistoryService.php`, `DailyReport/js/history.js`, `DailyReport/js/entries.js`, `DailyReport/index.php`): each history event shows an entry code, `DR-` plus the row id (for example `DR-67`). The same code appears in a Code column on that day's entries, so a log line can be matched to a row. Older history uses the id already stored on the log

### Changed

- **Planning** (`Planning/index.php`, `Planning/lib/assets.php`): the page is served from `index.php`. Styles and scripts use a file-modified timestamp so browsers pick up new files. `index.html` redirects to that page
- **Planning:** the sidebar matches the other pages: Daily Report, Planning, DR Access Request, DR Approvals, JMC, Reports, and Web Overtime. Planning is the current tab. DR Approvals still appears only for users who have that access

### Notes

- No migration

---

## [1.5.4] - 2026-11-06

Web Overtime is in the sidebar on JMC, Reports, DR Access Request, and DR Approvals.

### Added

- **JMC, Reports, DR Access Request, and DR Approvals:** Web Overtime in the sidebar, same as Daily Report. It is visible to every user on those pages

### Notes

- Override still shows Web Overtime only for SYS and MNG
- No migration

---

## [1.5.3] - 2026-11-05

Overtime cannot be selected for KDT, WFH, or HWFH. Editing an overtime entry locks Manhour Type.

### Changed

- **Daily Report** (`DailyReport/js/form.js`): Overtime is disabled in Manhour Type when the location is KDT, WFH, or HWFH, and Regular is selected instead. A dispatch location still allows Overtime
- **Daily Report** (`DailyReport/js/form.js`, `DailyReport/js/entries.js`): editing an existing Overtime entry disables Manhour Type so it cannot be changed. Add mode leaves the dropdown enabled

### Notes

- Weekends and holidays still lock the entry to Overtime
- No migration

---

## [1.5.2] - 2026-11-04

KDT Internal Activities logged under a subgroup now appear on that group's Man-Hour Report.

### Fixed

- **Man-Hour Report** (`Reports/MHReport/php/get_emplist.php`): an employee was left off a group's report when their main group was different and the hours were on a shared internal project (KDT Internal Activities, Training, or Business Trip & Other). The report already added those people for Management and Development, Analysis & IT. They are now added for the other internal projects too, so the hours show in that group's KDT columns. Hours stay with the group selected on the Daily Report entry and still do not appear on the main-group report

### Notes

- Leave is still excluded
- No migration

---

## [1.5.1] - 2026-11-03

Web Overtime is in the Daily Report menu, and copying a day leaves out overtime manhours.

### Added

- **Daily Report:** Web Overtime in the sidebar, for every user

### Changed

- **Daily Report** (`DailyReport/api/copy_entries.php`): copying entries skips overtime manhours

### Notes

- Managers (MNG) can still copy overtime manhours
- No migration

---

## [1.5.0] - 2026-10-16

KHI Group Code of Conduct can be logged under KDT Wide Training.

### Added

- **KHI Group Code of Conduct** JRD under KDT Wide Training. It is company-wide (`fldGroup` NULL), same as the other KDT Wide activities. Daily Report, JMC, Override, and the KDT Wide Training Report list it with those activities

### Notes

- Run: `php SQL/migrations/20261016_add_khi_group_code_of_conduct.php`
- Safe to run more than once. Training and KDT Wide Training are looked up by name
- Hours still bill 100% KDT with the rest of KDT Wide Training via `mh_billing.php`
- Depends on KDT Wide Training input (1.2.0)

---

## [1.4.1] - 2026-10-09

Special Leave hours in Monthly Standard appear under EL, PL, ML, Others.

### Changed

- **Monthly Standard** (`Reports/MonthlyStandard/` and `Reports/MonthlyStandard_new/`): leave other than Vacation Leave and Sick Leave, including Special Leave, is written to the EL, PL, ML, Others row. Previously only a fixed list of item IDs (EL, ML, PL, TbL, LL) was included, so a new leave type was left out

### Notes

- Depends on the Special Leave item added in 1.4.0
- Vacation Leave and Sick Leave stay on their own rows

---

## [1.4.0] - 2026-10-08

Special Leave hours can be logged in Daily Report.

### Added

- **Special Leave** item under Leave. It is visible to every group (`fldGroup` NULL). Leave entries do not require a job request, so no JRD is seeded

### Notes

- Run: `php SQL/migrations/20261008_add_special_leave.php`
- Safe to run more than once. Leave is looked up by project name, so the project ID can differ per environment
- Monthly Standard output for these hours is in 1.4.1, not this release

---

## [1.3.2] - 2026-09-25

WFH hours in Accounting Report and Individual Report follow the hours that were logged, the same as KDT and other locations.

### Changed

- **Accounting Report**
  - Regular, overtime, and leave for WFH are no longer based on the expected total work hours. They follow the hours that were logged, the same as KDT and other locations
  - Optimized report loading
- **Individual Report**
  - Overtime for WFH is no longer based on the expected total work hours. It follows the overtime that was logged, the same as other locations
  - Optimized report loading

### Notes

- This is the output pass called out in 1.3.1. Daily Report and Override already used logged WFH hours
- Monthly Standard was not part of this change

---

## [1.3.1] - 2026-09-22

WFH hours in Daily Report and Override follow the same rules as other locations. A Drawing Monitoring Report bug that left placeholder text in Total Manhour is fixed.

### Changed

- **Daily Report:** selecting WFH no longer forces man-hour type to Regular or locks the dropdown. On workdays, Regular and Overtime are both available, same as KDT/HWFH. Weekends and holidays still lock to Overtime
- **Daily Report time cards:** WFH uses the same 8-hour checks as other locations (Regular over/under 8, OT/leave highlighting)
- **Override:** same WFH input and time-card behavior on add and edit

### Fixed

- **Drawing Monitoring Report bug:** some Total Manhour cells stayed as the placeholder text `totPlan` / `totActual` instead of hours. Every row now shows the summed planned and actual hours for the selected month, or `0` when there are none

### Notes

- Input only. Accounting, Individual, and Monthly Standard reports still use the old WFH 7.5-hour rules until the output pass
- SYS / MNG / PIP / IT still cannot pick Overtime in Daily Report via `overtimeTest.js` (Web Overtime link); that is unchanged and is not WFH-specific

---

## [1.3.0] - 2026-09-18

Daily Report history, R&D Manhour Report, MH Report billing shares, and KDT Wide Training Report.

### Added

- Daily Report **History**: Created / Updated / Deleted log with before-and-after values, actor, timestamp, report date, and an Override badge when a supervisor made the change (including Override-module edits). Copy From is not a separate action; copied rows are logged as Created
- **R&D Manhour Report** (`Reports/RDReport/`): monthly R&D hours by employee, grouped by BU, with pivot / by-group views, print, and Excel export. Groups are multi-select; users with all-group access can include several BUs
- Reports hub card for R&D Manhour Report
- Report permissions: R&D Report Access (54) and R&D Report All Group Access (55). Idempotent migration copies current Man-Hour Report grants
- **KDT Wide Training Report** (`Reports/KDTWideReport/`): same layout as the R&D report, with shared JRD columns. Access (56) and All Group Access (57)
- Reports hub card for KDT Wide Training Report
- Report permissions: KDT Wide Training Report Access (56) and All Group Access (57). Idempotent migrations create the module and copy current Man-Hour Report grants

### Changed

- **Man-Hour Report billing:** KDT vs BU split is no longer read from item-name suffixes (`[50% KDT]`, `[100% KHI]`). Shares live in `Reports/MHReport/php/mh_billing.php` (0–100 = KDT share; BU gets the remainder)
- Training / KIA items that used to split 50/50 now bill **100% KDT** (K1/K2), including Training for New Employee, Trainer for Multiple BU, Trainer for One BU, Research & Development, and **KDT Wide Training**. **Trainer for KHI Engineer** stays 100% BU
- Training item labels dropped the percent suffix (name only). Daily Report rows are unchanged (`fldID` stays the same)
- Groups with no KHI counterpart: any remaining partial share still goes 100% to KDT (same rule as before)

### Notes

- Depends on R&D hour input (1.1.0) and KDT Wide Training input (1.2.0)
- To change a split later, edit `mhKdtShareByItemName()` — do not put `%` back in the item name
- Run: `php SQL/migrations/20260901_copy_mh_report_permissions_to_rd_report.php`
- Run: `php SQL/migrations/20260901_rename_trainer_for_one_bu.php`
- Run: `SQL/migrations/20260909_dailyreport_history.sql` (PHP also creates `dailyreport_history` if missing)
- Run: `php SQL/migrations/20260916_add_kdt_wide_report_permissions.php`
- Run: `php SQL/migrations/20260916_copy_mh_report_permissions_to_kdt_wide_report.php`

---

## [1.2.0] - 2026-09-16

KDT Wide Training hours can be logged in Daily Report.

### Added

- **KDT Wide Training** item under Training, with two company-wide JRDs (People management training program, Work Evolution Guidance). JRDs are item-scoped (`fldGroup` NULL), not the shared Training pool. Daily Report, JMC, and Override list those JRDs for every group

### Notes

- Run: `php SQL/migrations/20260916_add_kdt_wide_training.php`
- Man-Hour Report bills this item at 100% KDT via `mh_billing.php`
- The KDT Wide Training Report is in 1.3.0, not this release

---

## [1.1.0] - 2026-09-10

Research & Development hours can be logged in Daily Report.

### Added

- Daily Report: employees can log **Research & Development** hours under KDT Internal Activities. Unlike other KIA items, the JRD is not auto-selected; only the selected group's JRDs are listed (groups manage those JRDs in JMC)

### Notes

- Depends on the shared R&D item of work (see 2026-08-27)
- The R&D Manhour Report is in 1.3.0, not this release

---

## [2026-08-27] - Add Research & Development Item (KIA)

### Added

- Added shared Item of Work `Research & Development` under KDT Internal Activities (project ID 2)
- Added idempotent migration under `SQL/migrations/` for other developers to apply
- JMC: managers can open R&D and manage group-owned JRDs (title only; scoped by `#myGroup`)

### Changed

- JMC exception for R&D under KIA: drill-down + Add/Edit/Delete/Activate JRD enabled; other KIA items unchanged
- JMC: fixed default-project ID checks so Meeting/Kaizen/Presentation/Hiring no longer show clickable JRD drill-down (R&D only)
- Daily Report: R&D under KIA requires manual JRD selection; lists only the selected group's JRDs (other KIA items still auto-select)
- Daily Report: automatic cache-busting via `filemtime` (`index.php` + `lib/assets.php`) so users do not need hard refresh after deploys
- JMC: automatic cache-busting via `filemtime` (`index.php` + `lib/assets.php`)

### Removed

- Daily Report unused leftovers: `DR_v3.js`, `newDR.js`, `jquery.table2excel.js`, `neoBootstrap.css`, `index.css`, `fonts/font/demo.html`
- JMC unused leftovers: `selectpicker.js/css`, `w3-kawasaki.css`, `bootstrap.bundle.min.js`, `get_version.php`, `fonts/font/demo.html`, unused jQuery UI package extras (kept `jquery-ui.min.js`)

### Notes

- Item uses `fldGroup = NULL` (visible to all groups) and `fldPriority = 0`
- No JRDs are seeded; each group will manage their own JRDs via JMC
- Run: `php SQL/migrations/20260827_add_research_and_development_item.php`
- R&D item ID resolved by name via `JMC/ajax/get_rditem_id.php`
- Kept `overtimeTest.js` (still referenced / may be re-enabled)
- Open Daily Report via `/DailyReport/` (serves `index.php`); old `index.html` redirects there

---
## [2026-04-08] - Startup Config Fix & Management Item Update

### Added

- Added new item selection for Management projects (for GM use case)
- Inserted corresponding records in itemofworkstable, itemlabels, and drawingreference
- Updated item priority for proper ordering

### Changed

- Aligned local MonthlyStandard folder with deployed server version to prevent environment mismatch

### Fixed

- Fixed broken get_startup_config.php response caused by removing array unpacking (...$systemIds)
- Restored correct data structure being sent to frontend

### Notes

- Backend compatibility issue identified (older PHP version does not support array unpacking)
- Be careful when modifying data structures shared with frontend — silent breakages will cascade

---

## [2026-04-07] - DR Unlock Improvements

### Added

- Added request reason field for unlock requests
- Added denial reason modal for approvers
- Added Request ID column on DR Approvals tables

### Changed

- Request form & Requests for me table is now hidden for users without override access
- Group selector behavior retained for override users
- Changed Daily Report lock overlay for normal users to "Please coordinate with your group leader".

### Fixed

- Fixed incorrect month label display (Feb showing as March)
- Fixed locking message not updating correctly
- Fixed email recipient issue (approver not included in CC)
- Fixed month accessing for approved request enabled editing all previous months

### Notes

- Requires DB column `request_reason` and `action_reason`
- Ensure frontend uses updated textarea ID: `requestReason` and `actionReason`

---

## [2026-04-01] - Initial Locking Feature

### Added

- Implemented Daily Report locking system
- Added Temporary Access Request feature
- Added approval/denial workflow
- Email for Requests and Status Updates

### Changed

- Editing restricted outside editable month

### Notes

- Locking follows first working day at 1:00 PM rule
