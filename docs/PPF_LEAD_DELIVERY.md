# PPF service lead database copy

## Mapping

PPF uses the existing customer-enquiry table `tbl_SaveContactForm7_8`, not the franchise table. No migration or additional checkpoint is needed.

| Submitted value | Existing storage |
| --- | --- |
| Name | `first_name` (50 characters); `last_name` remains null |
| Phone | `your_phone` (20 characters), validated and normalized using the existing phone helper |
| City | `city` (50 characters, optional) |
| Car | `car_model` (120-character input limit, optional) |
| Service | Server-assigned `interested_in=PPF` |
| Website identity | Server-assigned `source=website-ppf`, `query_type=service-enquiry` |
| Vehicle / service / message / campaign source / GCLID / page / browser timestamp | Readable multiline summary in `TypeMessage`; existing individual columns remain authoritative |
| Acceptance time | Server-assigned `created_on`; browser timestamp never controls eligibility |

Message is limited to 4,000 characters, GCLID to 500 and campaign source to 2,048. Page must be `PPF`. Campaign source is untrusted attribution and cannot replace the trusted database marker or outgoing `website_source=detailing-devils-website`. No email is collected by this form.

## Existing delivery stream

`LeadSources` includes only the exact service-enquiry combinations `website-home` or `website-ppf` with `query_type=service-enquiry`. Both use the existing internal `homepage` source, source-record ID and permanent service checkpoint. Existing ID and original submission-time cutoffs still apply; no checkpoint is created or reset. The other three franchise sources are unchanged.

PPF becomes `PPF Enquiry` / `service-enquiry`, kind `service`, interest `PPF`, with no franchise model. Details contain available vehicle, message, GCLID, campaign source, page and browser submission timestamp. Ordinary homepage enquiries retain their existing payload. New PPF summaries use `Vehicle`, `Interested in`, `Message`, `Campaign source`, `GCLID`, `Page` and `Timestamp` labels, omitting empty values. Continuation lines are indented by two spaces, so multiline customer answers cannot be mistaken for metadata labels. The PPF mapper removes that added indentation when building the existing payload. Previously saved PPF JSON is still supported and is not rewritten; malformed JSON is retained for review rather than sent.

The existing command, scheduler, sender, UUID reference, immutable payload, processing lease and retries are unchanged. Repeated discovery or retries do not create another delivery for the same website record. There is no new ten-minute coalescing rule: separate accepted POSTs create separate enquiries. The browser's existing pending guard prevents repeated clicks during one request; this is not cross-session idempotency. Provider-side idempotency remains necessary for uncertain webhook responses.

## Google Sheets and browser behavior

The original endpoint and ten fields remain unchanged. Sheets and Laravel saving run independently. CSRF is sent only to Laravel, never to Google. Local success waits for the Sheet request to settle and uses the existing thank-you URL; the agency's opaque `no-cors` response cannot confirm Sheet persistence. A local failure displays a warning that Sheets may already have received the enquiry, without automatically resubmitting. No atomic guarantee exists across Sheets, MySQL and CallVault.

## Manual deployment

Runtime files only:

- `app/Http/Controllers/PpfEnquiryController.php`
- `app/Services/LeadDelivery/LeadSources.php`
- `routes/web.php`
- `routes/ppf.php`
- `resources/views/landing-pages/paint-protection-film/index.blade.php`

All paths are relative to `APP_ROOT`; there are no changed public assets. Upload the controller and mapper first, then routes/ppf.php, routes/web.php, and Blade last. Follow the existing route-cache-disabled deployment workflow; refresh compiled Blade views only if stale, using the approved hosting procedure.

Do not run activation, change configuration, reset checkpoints or add cron jobs. The existing enabled production scheduler will discover eligible new PPF enquiries after the endpoint is deployed. Before deployment, confirm the existing four checkpoint rows and table columns; investigate any preexisting `website-ppf` rows above the current service cutoff before widening discovery. This task performs no shared database writes or queries of customer records.

Rollback: restore the previous Sheets-only Blade to stop new PPF database submissions. Preserve all existing lead and delivery records; already accepted eligible rows may still be delivered by the scheduler. Coordinate any intended delivery stop separately rather than deleting data or checkpoints.

## Readable-storage follow-up

Only `app/Services/LeadDelivery/LeadSources.php` and `app/Http/Controllers/PpfEnquiryController.php` need uploading for the readable-summary change. Upload the backward-compatible mapper first, then the controller. No Blade, routes, public assets, configuration, migration or activation changes. Existing encrypted delivery snapshots are untouched. Historical source rows remain unchanged.

## Verification limitations

Automated verification uses isolated in-memory SQLite and mocked HTTP/JavaScript requests. Native MySQL execution and a real PPF submission are not part of this local implementation. No real webhook calls, deployment or shared-database writes are permitted during review.
