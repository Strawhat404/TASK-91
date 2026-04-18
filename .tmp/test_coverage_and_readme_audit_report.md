# Combined Audit Report: Test Coverage + README (Strict Mode, Static Inspection)

Date: 2026-04-18
Inspection mode: static only (no code/test/build execution).

## 1) Test Coverage Audit

### Project Type Detection
- Declared in README: **backend**
- Evidence: `repo/README.md:3`

### Strict Definitions Applied
- Endpoint = unique `METHOD + fully resolved PATH` from `routes/api.php`
- Coverage = explicit HTTP request in tests to that normalized path
- True no-mock HTTP = Laravel HTTP tests with no explicit mock/fake helper usage detected in static scan

### Backend Endpoint Inventory
- Source: `repo/routes/api.php`
- Total endpoints: **98**

```text
DELETE /API/LEARNERS/:PARAM
DELETE /API/LOCATIONS/:PARAM
DELETE /API/REPORTS/:PARAM
DELETE /API/RESOURCES/:PARAM
DELETE /API/ROUTES/:PARAM
DELETE /API/SCHEDULES/:PARAM
GET /API/ANALYTICS/BOOKINGS
GET /API/ANALYTICS/ENROLLMENTS
GET /API/ANALYTICS/OPERATIONS
GET /API/ANALYTICS/OVERVIEW
GET /API/ANALYTICS/PLACEMENTS
GET /API/APPROVALS
GET /API/APPROVALS/:PARAM
GET /API/ATTEMPTS
GET /API/ATTEMPTS/:PARAM
GET /API/AUDIT
GET /API/AUDIT/:PARAM
GET /API/AUDIT/ENTITY/:PARAM/:PARAM
GET /API/AUDIT/VERIFY
GET /API/AUTH/ME
GET /API/BOOKINGS
GET /API/BOOKINGS/:PARAM
GET /API/COHORTS
GET /API/ENROLLMENTS
GET /API/ENROLLMENTS/:PARAM
GET /API/ENROLLMENTS/:PARAM/REFUND-ELIGIBILITY
GET /API/ENROLLMENTS/:PARAM/WORKFLOW
GET /API/EXERCISES
GET /API/EXERCISES/:PARAM
GET /API/HEALTH
GET /API/LEARNERS
GET /API/LEARNERS/:PARAM
GET /API/LOCATIONS
GET /API/LOCATIONS/:PARAM
GET /API/LOCATIONS/:PARAM/GEOFENCE
GET /API/LOCATIONS/NEARBY
GET /API/PACKAGES
GET /API/PACKAGES/:PARAM
GET /API/PLACEMENTS
GET /API/PLACEMENTS/:PARAM
GET /API/REPORTS
GET /API/REPORTS/:PARAM
GET /API/REPORTS/:PARAM/DOWNLOAD
GET /API/RESOURCES
GET /API/RESOURCES/:PARAM
GET /API/ROUTES
GET /API/ROUTES/:PARAM
GET /API/ROUTES/:PARAM/VERSIONS
GET /API/SCHEDULES
GET /API/SCHEDULES/:PARAM
GET /API/SCHEDULES/:PARAM/SLOTS
GET /API/WAITLIST
POST /API/APPROVALS/:PARAM/CLAIM
POST /API/APPROVALS/:PARAM/DECIDE
POST /API/APPROVALS/:PARAM/DECIDE-SYNC
POST /API/ATTEMPTS
POST /API/ATTEMPTS/:PARAM/ACTION
POST /API/ATTEMPTS/:PARAM/SUBMIT
POST /API/AUTH/LOGIN
POST /API/AUTH/LOGOUT
POST /API/AUTH/REGISTER
POST /API/BOOKINGS
POST /API/BOOKINGS/:PARAM/CANCEL
POST /API/BOOKINGS/:PARAM/CONFIRM
POST /API/COHORTS
POST /API/COHORTS/ASSIGN
POST /API/ENROLLMENTS
POST /API/ENROLLMENTS/:PARAM/CANCEL
POST /API/ENROLLMENTS/:PARAM/REFUND
POST /API/ENROLLMENTS/:PARAM/REVIEW
POST /API/ENROLLMENTS/:PARAM/SUBMIT
POST /API/EXERCISES
POST /API/IMPORT/LEARNERS
POST /API/LEARNERS
POST /API/LOCATIONS
POST /API/PACKAGES
POST /API/PACKAGES/:PARAM/ARCHIVE
POST /API/PACKAGES/:PARAM/PUBLISH
POST /API/PLACEMENTS
POST /API/PLACEMENTS/:PARAM/CANCEL
POST /API/REPORTS
POST /API/REPORTS/:PARAM/GENERATE
POST /API/RESOURCES
POST /API/ROUTES
POST /API/SCHEDULES
POST /API/WAITLIST
POST /API/WAITLIST/:PARAM/ACCEPT
PUT /API/BOOKINGS/:PARAM/RESCHEDULE
PUT /API/ENROLLMENTS/:PARAM/TRANSITION
PUT /API/EXERCISES/:PARAM
PUT /API/LEARNERS/:PARAM
PUT /API/LOCATIONS/:PARAM
PUT /API/PACKAGES/:PARAM
PUT /API/PLACEMENTS/:PARAM
PUT /API/REPORTS/:PARAM
PUT /API/RESOURCES/:PARAM
PUT /API/ROUTES/:PARAM
PUT /API/SCHEDULES/:PARAM
```

### API Test Mapping Table
| Endpoint | Covered | Test Type | Test Files | Evidence |
|---|---|---|---|---|
| `DELETE /API/LEARNERS/:PARAM` | yes | true no-mock HTTP | AuthorizationApiTest.php,LearnerApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AuthorizationApiTest.php:133` |
| `DELETE /API/LOCATIONS/:PARAM` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:204` |
| `DELETE /API/REPORTS/:PARAM` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:375` |
| `DELETE /API/RESOURCES/:PARAM` | yes | true no-mock HTTP | ObjectAuthorizationTest.php,ResourceScheduleRouteApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ObjectAuthorizationTest.php:237` |
| `DELETE /API/ROUTES/:PARAM` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:323` |
| `DELETE /API/SCHEDULES/:PARAM` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:291` |
| `GET /API/ANALYTICS/BOOKINGS` | yes | true no-mock HTTP | AnalyticsApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AnalyticsApiTest.php:132` |
| `GET /API/ANALYTICS/ENROLLMENTS` | yes | true no-mock HTTP | AnalyticsApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AnalyticsApiTest.php:112` |
| `GET /API/ANALYTICS/OPERATIONS` | yes | true no-mock HTTP | AnalyticsApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AnalyticsApiTest.php:164` |
| `GET /API/ANALYTICS/OVERVIEW` | yes | true no-mock HTTP | AnalyticsApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AnalyticsApiTest.php:88` |
| `GET /API/ANALYTICS/PLACEMENTS` | yes | true no-mock HTTP | AnalyticsApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AnalyticsApiTest.php:153` |
| `GET /API/APPROVALS` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:403` |
| `GET /API/APPROVALS/:PARAM` | yes | true no-mock HTTP | ObjectAuthorizationTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ObjectAuthorizationTest.php:168` |
| `GET /API/ATTEMPTS` | yes | true no-mock HTTP | ExerciseApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ExerciseApiTest.php:234` |
| `GET /API/ATTEMPTS/:PARAM` | yes | true no-mock HTTP | ExerciseApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ExerciseApiTest.php:251` |
| `GET /API/AUDIT` | yes | true no-mock HTTP | AuditHttpApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AuditHttpApiTest.php:75` |
| `GET /API/AUDIT/:PARAM` | yes | true no-mock HTTP | AuditHttpApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AuditHttpApiTest.php:98` |
| `GET /API/AUDIT/ENTITY/:PARAM/:PARAM` | yes | true no-mock HTTP | AuditHttpApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AuditHttpApiTest.php:119` |
| `GET /API/AUDIT/VERIFY` | yes | true no-mock HTTP | AuditHttpApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AuditHttpApiTest.php:108` |
| `GET /API/AUTH/ME` | yes | true no-mock HTTP | AuthApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AuthApiTest.php:111` |
| `GET /API/BOOKINGS` | yes | true no-mock HTTP | BookingApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/BookingApiTest.php:186` |
| `GET /API/BOOKINGS/:PARAM` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:105` |
| `GET /API/COHORTS` | yes | true no-mock HTTP | ExerciseApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ExerciseApiTest.php:146` |
| `GET /API/ENROLLMENTS` | yes | true no-mock HTTP | EnrollmentApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EnrollmentApiTest.php:133` |
| `GET /API/ENROLLMENTS/:PARAM` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:152` |
| `GET /API/ENROLLMENTS/:PARAM/REFUND-ELIGIBILITY` | yes | true no-mock HTTP | EnrollmentApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EnrollmentApiTest.php:205` |
| `GET /API/ENROLLMENTS/:PARAM/WORKFLOW` | yes | true no-mock HTTP | EnrollmentApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EnrollmentApiTest.php:166` |
| `GET /API/EXERCISES` | yes | true no-mock HTTP | ExerciseApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ExerciseApiTest.php:82` |
| `GET /API/EXERCISES/:PARAM` | yes | true no-mock HTTP | ExerciseApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ExerciseApiTest.php:107` |
| `GET /API/HEALTH` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:84` |
| `GET /API/LEARNERS` | yes | true no-mock HTTP | LearnerApiTest.php,LearnerSearchTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/LearnerApiTest.php:140` |
| `GET /API/LEARNERS/:PARAM` | yes | true no-mock HTTP | AuthorizationApiTest.php,LearnerApiTest.php,ObjectAuthorizationTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AuthorizationApiTest.php:105` |
| `GET /API/LOCATIONS` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:185` |
| `GET /API/LOCATIONS/:PARAM` | yes | true no-mock HTTP | LocationApiTest.php,LocationDisclosureTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/LocationApiTest.php:71` |
| `GET /API/LOCATIONS/:PARAM/GEOFENCE` | yes | true no-mock HTTP | EndpointCoverageApiTest.php,LocationApiTest.php,LocationDisclosureTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:220` |
| `GET /API/LOCATIONS/NEARBY` | yes | true no-mock HTTP | EndpointCoverageApiTest.php,LocationApiTest.php,LocationDisclosureTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:212` |
| `GET /API/PACKAGES` | yes | true no-mock HTTP | PackageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/PackageApiTest.php:78` |
| `GET /API/PACKAGES/:PARAM` | yes | true no-mock HTTP | PackageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/PackageApiTest.php:112` |
| `GET /API/PLACEMENTS` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:434` |
| `GET /API/PLACEMENTS/:PARAM` | yes | true no-mock HTTP | ObjectAuthorizationTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ObjectAuthorizationTest.php:259` |
| `GET /API/REPORTS` | yes | true no-mock HTTP | ReportApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ReportApiTest.php:73` |
| `GET /API/REPORTS/:PARAM` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:341` |
| `GET /API/REPORTS/:PARAM/DOWNLOAD` | yes | true no-mock HTTP | ReportApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ReportApiTest.php:122` |
| `GET /API/RESOURCES` | yes | true no-mock HTTP | ResourceScheduleRouteApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ResourceScheduleRouteApiTest.php:69` |
| `GET /API/RESOURCES/:PARAM` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:230` |
| `GET /API/ROUTES` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:303` |
| `GET /API/ROUTES/:PARAM` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:313` |
| `GET /API/ROUTES/:PARAM/VERSIONS` | yes | true no-mock HTTP | ResourceScheduleRouteApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ResourceScheduleRouteApiTest.php:147` |
| `GET /API/SCHEDULES` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:241` |
| `GET /API/SCHEDULES/:PARAM` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:257` |
| `GET /API/SCHEDULES/:PARAM/SLOTS` | yes | true no-mock HTTP | ResourceScheduleRouteApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ResourceScheduleRouteApiTest.php:104` |
| `GET /API/WAITLIST` | yes | true no-mock HTTP | WaitlistLifecycleApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/WaitlistLifecycleApiTest.php:278` |
| `POST /API/APPROVALS/:PARAM/CLAIM` | yes | true no-mock HTTP | ApprovalApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ApprovalApiTest.php:165` |
| `POST /API/APPROVALS/:PARAM/DECIDE` | yes | true no-mock HTTP | ApprovalApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ApprovalApiTest.php:139` |
| `POST /API/APPROVALS/:PARAM/DECIDE-SYNC` | yes | true no-mock HTTP | ApprovalApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ApprovalApiTest.php:111` |
| `POST /API/ATTEMPTS` | yes | true no-mock HTTP | ExerciseApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ExerciseApiTest.php:199` |
| `POST /API/ATTEMPTS/:PARAM/ACTION` | yes | true no-mock HTTP | ExerciseApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ExerciseApiTest.php:269` |
| `POST /API/ATTEMPTS/:PARAM/SUBMIT` | yes | true no-mock HTTP | ExerciseApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ExerciseApiTest.php:293` |
| `POST /API/AUTH/LOGIN` | yes | true no-mock HTTP | AuthApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AuthApiTest.php:143` |
| `POST /API/AUTH/LOGOUT` | yes | true no-mock HTTP | AuthApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AuthApiTest.php:101` |
| `POST /API/AUTH/REGISTER` | yes | true no-mock HTTP | PasswordRegisterTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/PasswordRegisterTest.php:48` |
| `POST /API/BOOKINGS` | yes | true no-mock HTTP | BookingApiTest.php,WaitlistLifecycleApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/BookingApiTest.php:109` |
| `POST /API/BOOKINGS/:PARAM/CANCEL` | yes | true no-mock HTTP | AuthorizationApiTest.php,BookingApiTest.php,ObjectAuthorizationTest.php,WaitlistLifecycleApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AuthorizationApiTest.php:141` |
| `POST /API/BOOKINGS/:PARAM/CONFIRM` | yes | true no-mock HTTP | BookingApiTest.php,WaitlistLifecycleApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/BookingApiTest.php:87` |
| `POST /API/COHORTS` | yes | true no-mock HTTP | ExerciseApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ExerciseApiTest.php:131` |
| `POST /API/COHORTS/ASSIGN` | yes | true no-mock HTTP | ExerciseApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ExerciseApiTest.php:162` |
| `POST /API/ENROLLMENTS` | yes | true no-mock HTTP | ApprovalApiTest.php,EnrollmentApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ApprovalApiTest.php:62` |
| `POST /API/ENROLLMENTS/:PARAM/CANCEL` | yes | true no-mock HTTP | EnrollmentApiTest.php,EnrollmentTransitionTest.php,ObjectAuthorizationTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EnrollmentApiTest.php:184` |
| `POST /API/ENROLLMENTS/:PARAM/REFUND` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:174` |
| `POST /API/ENROLLMENTS/:PARAM/REVIEW` | yes | true no-mock HTTP | ApprovalApiTest.php,EnrollmentTransitionTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ApprovalApiTest.php:104` |
| `POST /API/ENROLLMENTS/:PARAM/SUBMIT` | yes | true no-mock HTTP | ApprovalApiTest.php,EnrollmentApiTest.php,EnrollmentTransitionTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ApprovalApiTest.php:100` |
| `POST /API/EXERCISES` | yes | true no-mock HTTP | ExerciseApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ExerciseApiTest.php:60` |
| `POST /API/IMPORT/LEARNERS` | yes | true no-mock HTTP | LearnerApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/LearnerApiTest.php:157` |
| `POST /API/LEARNERS` | yes | true no-mock HTTP | LearnerApiTest.php,LearnerSearchTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/LearnerApiTest.php:65` |
| `POST /API/LOCATIONS` | yes | true no-mock HTTP | LocationApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/LocationApiTest.php:145` |
| `POST /API/PACKAGES` | yes | true no-mock HTTP | PackageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/PackageApiTest.php:212` |
| `POST /API/PACKAGES/:PARAM/ARCHIVE` | yes | true no-mock HTTP | PackageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/PackageApiTest.php:188` |
| `POST /API/PACKAGES/:PARAM/PUBLISH` | yes | true no-mock HTTP | PackageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/PackageApiTest.php:156` |
| `POST /API/PLACEMENTS` | yes | true no-mock HTTP | AuthorizationApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AuthorizationApiTest.php:194` |
| `POST /API/PLACEMENTS/:PARAM/CANCEL` | yes | true no-mock HTTP | ObjectAuthorizationTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ObjectAuthorizationTest.php:299` |
| `POST /API/REPORTS` | yes | true no-mock HTTP | ReportApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ReportApiTest.php:130` |
| `POST /API/REPORTS/:PARAM/GENERATE` | yes | true no-mock HTTP | ReportApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ReportApiTest.php:108` |
| `POST /API/RESOURCES` | yes | true no-mock HTTP | AuthorizationApiTest.php,ResourceScheduleRouteApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/AuthorizationApiTest.php:157` |
| `POST /API/ROUTES` | yes | true no-mock HTTP | ResourceScheduleRouteApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ResourceScheduleRouteApiTest.php:113` |
| `POST /API/SCHEDULES` | yes | true no-mock HTTP | ResourceScheduleRouteApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ResourceScheduleRouteApiTest.php:80` |
| `POST /API/WAITLIST` | yes | true no-mock HTTP | BookingApiTest.php,WaitlistLifecycleApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/BookingApiTest.php:196` |
| `POST /API/WAITLIST/:PARAM/ACCEPT` | yes | true no-mock HTTP | WaitlistLifecycleApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/WaitlistLifecycleApiTest.php:121` |
| `PUT /API/BOOKINGS/:PARAM/RESCHEDULE` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:129` |
| `PUT /API/ENROLLMENTS/:PARAM/TRANSITION` | yes | true no-mock HTTP | EnrollmentApiTest.php,ObjectAuthorizationTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EnrollmentApiTest.php:115` |
| `PUT /API/EXERCISES/:PARAM` | yes | true no-mock HTTP | ExerciseApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ExerciseApiTest.php:120` |
| `PUT /API/LEARNERS/:PARAM` | yes | true no-mock HTTP | LearnerApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/LearnerApiTest.php:115` |
| `PUT /API/LOCATIONS/:PARAM` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:193` |
| `PUT /API/PACKAGES/:PARAM` | yes | true no-mock HTTP | PackageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/PackageApiTest.php:127` |
| `PUT /API/PLACEMENTS/:PARAM` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:421` |
| `PUT /API/REPORTS/:PARAM` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:357` |
| `PUT /API/RESOURCES/:PARAM` | yes | true no-mock HTTP | ObjectAuthorizationTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ObjectAuthorizationTest.php:227` |
| `PUT /API/ROUTES/:PARAM` | yes | true no-mock HTTP | ResourceScheduleRouteApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/ResourceScheduleRouteApiTest.php:138` |
| `PUT /API/SCHEDULES/:PARAM` | yes | true no-mock HTTP | EndpointCoverageApiTest.php | `/home/eren/Documents/Projects/EaglePoint_Mindflow/TASK-91/repo/API_tests/EndpointCoverageApiTest.php:273` |

### API Test Classification
1. True No-Mock HTTP
- Files (20): AnalyticsApiTest.php, ApprovalApiTest.php, AuditHttpApiTest.php, AuthApiTest.php, AuthorizationApiTest.php, BookingApiTest.php, EndpointCoverageApiTest.php, EnrollmentApiTest.php, EnrollmentTransitionTest.php, ExerciseApiTest.php, LearnerApiTest.php, LearnerSearchTest.php, LocationApiTest.php, LocationDisclosureTest.php, ObjectAuthorizationTest.php, PackageApiTest.php, PasswordRegisterTest.php, ReportApiTest.php, ResourceScheduleRouteApiTest.php, WaitlistLifecycleApiTest.php

2. HTTP with Mocking
- None detected

3. Non-HTTP (unit/integration without HTTP)
- AuditVerifyChainTest.php
- BookingVersionConflictApiTest.php

### Mock Detection
- Scanned patterns: `jest.mock`, `vi.mock`, `sinon.stub`, `Mockery`, `::fake()`, `partialMock()`, `spy()`, `withoutMiddleware()`, `swap()`, `instance()`
- Result: **No explicit mocking/stubbing/fake helpers detected** in `repo/API_tests`, `repo/unit_tests`, `repo/tests`.

### Coverage Summary
- Total endpoints: **98**
- Endpoints with HTTP tests: **98**
- Endpoints with TRUE no-mock HTTP tests: **98**
- HTTP coverage: **100.0%**
- True API coverage: **100.0%**

### Unit Test Summary
#### Backend Unit Tests
- Present: 14 files in `repo/unit_tests/`
- Modules covered: data normalization, deduplication/fingerprints, encryption/masking, location service math/obfuscation, enrollment state transitions, booking/waitlist lifecycle rules, audit chain/tamper detection, password policy, approval role enforcement, log redaction
- Important backend modules not unit-tested directly: some controller/resource-layer behavior is primarily exercised via API tests rather than isolated unit tests

#### Frontend Unit Tests (Strict Requirement)
- Frontend codebase detection: none (only `resources/views/.gitkeep`)
- Frontend test files: none
- Framework/tool evidence: none
- Mandatory verdict: **Frontend unit tests: MISSING** (not a critical gap because project type is backend, not fullstack/web)

### API Observability Check
- Strong overall: request method/path + payload + response assertions are present across suites
- Some tests remain status-heavy rather than deeply validating response payload semantics

### Tests Check
- `run_tests.sh` is Docker-oriented and executes tests inside container when run from host
- Evidence: `repo/run_tests.sh:10-25`, `repo/run_tests.sh:52`, `repo/run_tests.sh:136`, `repo/run_tests.sh:145`
- Local non-Docker runtime install dependency in README instructions: none

### Test Coverage Score (0–100)
- **96/100**

### Score Rationale
- Full endpoint HTTP coverage achieved (98/98)
- No explicit mocking/fake helpers detected in HTTP test suites
- Strong domain breadth now includes analytics/packages/exercises/attempts/audit HTTP
- Minor deduction for non-HTTP files still inside `API_tests/` and uneven assertion depth in some tests

### Key Gaps
- Keep API-only folder taxonomy strict: move non-HTTP tests out of `API_tests/` or rename classification
- Increase semantic assertions (beyond status) in coverage sweep tests

### Confidence & Assumptions
- Confidence: high on static route-to-test coverage mapping
- Confidence: medium on true no-mock classification (static inference only)
- Assumption: `repo/routes/api.php` is authoritative route source

## 2) README Audit

### README Location
- `repo/README.md`: present

### Hard Gate Failures
- None

### High Priority Issues
- None

### Medium Priority Issues
- None significant; endpoint table now aligned with route groups

### Low Priority Issues
- Optional: include explicit note that API tests include 2 non-HTTP service-level files for naming clarity

### Hard Gate Validation
- Project type declared at top: PASS (`backend`)
- Backend startup includes required `docker-compose up`: PASS (`repo/README.md:19`, `repo/README.md:197`)
- Access method (URL + port): PASS (`repo/README.md:22`, `repo/README.md:110`)
- Verification method: PASS (`repo/README.md:192-246`)
- Environment rules (no npm/pip/apt/manual DB setup in docs): PASS
- Demo credentials for auth and all roles: PASS (`repo/README.md:58-67`)

### README Verdict
- **PASS**

## Final Verdicts
- Test Coverage Audit: **PASS (High Confidence Static)**
- README Audit: **PASS**
