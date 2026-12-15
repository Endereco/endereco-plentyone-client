# Release Notes for EnderecoPlentyOneClient

## v1.1.0 (2026-12-15)

### Added

- The user guide has a new, prominent section "Important: avoiding
  common mistakes" with typical pitfalls and a rule of thumb for flows
  triggered by an order status.

### Changed

- New installations only check orders through a flow by default: "When
  should orders be queued for checking?" is now set to "Only through a
  flow that you set up yourself". Existing installations keep their saved
  setting.
- With "Right away, when an order comes in", the plugin no longer queues
  orders that already come in with a higher status than the waiting
  status, and leaves their status unchanged. You can have such orders
  checked through a flow.
- "Stopped" no longer pauses the queue, but releases waiting orders
  unchecked on the next run. They get their previous status back if they
  are still on the waiting status. So that no order is left on the
  waiting status when you disable the plugin, first choose "Draining" or
  "Stopped" and wait until no order carries the "Pending address
  validation" tag anymore.
- The queue is processed every 15 instead of every 5 minutes, with up to
  200 instead of 600 orders per hour.
- Queue runs are safeguarded against overlapping: only one run works off
  the queue at a time, so no order is checked twice.

### Fixed

- If a check fails in all of its attempts, e.g. because the API key is
  missing or wrong, the order now gets the target status for "no address
  found" instead of always returning to its previous status.
- If a setup step fails during deployment, it is retried on the next
  deployment.
- Name, marketplace texts and license (AGPL-3.0-or-later) are now stated
  consistently in all plugin files.

### TODO

- Deploy the plugin set after the update.
- If an order status triggers a flow with the action "Queue order for
  address validation" in your system, check your configuration against
  the rule of thumb in the user guide (section "Important: avoiding common
  mistakes").

## v1.0.1 (2026-11-11)

### Changed

- The tags "Address validation pending" and "Address validation failed"
  are now called "Pending address validation" and "Failed address
  validation". The order overview truncates long tag labels, and both old
  names became "Address valid..." - with the distinguishing word first,
  they stay easy to tell apart.
- The plugin declares PHP 8.0 as its minimum version and is therefore
  marked as "PHP 8 compatibility checked by the developer".

### Fixed

- Removed the deprecated `curl_close()` call (deprecated as of PHP 8.5,
  without effect since PHP 8.0). Behavior is unchanged.
- The plugin now reports its actual version to the Endereco service
  instead of 0.1.0.

### TODO

- Deploy the plugin set after the update.
- The plugin creates the new tags itself the first time it needs them.
  It no longer removes the tags with the old names: orders that still
  carry "Address validation pending" at the time of the update keep that
  tag even after the check - remove the old tag from them by hand.
- Once no order carries the old tags anymore, you can delete them.

## v1.0.0 (2026-09-24)

### Added

- Initial release.
- International address validation for order addresses.
- Automatic write-back of safe, unambiguous corrections to street, town,
  postal code, additional address line, and state.
- Automatic order status change after the check, with a configurable
  target status.
- Order tags that show the check's outcome directly in the order overview.
- An order comment with the check's result in plain text, optionally
  disabled.
- The full check result in the order properties, also usable to revert a
  correction.
- An order can be enqueued for checking automatically on arrival.
- Alternatively through a Flow building block that lets you decide
  yourself when a check runs, e.g. only after payment is received, or
  to deliberately re-check an order that was already checked before.

### TODO

- Enter your API key under the "endereco interface" configuration tab
  and save it.
- Check that the plugin set is linked to a client - without that link,
  none of the plugin's code runs.
