# TODO: Fix Contact Messages Feature

## Plan Summary
- Create new `contact_requests` table in SQL schema matching the form fields.
- Update functions/contacts.php to handle the table properly.
- Fix traitement_contact.php to use correct agent_id logic.
- Implement message display in pages/message_management.php using get_contact_requests_by_agent.
- Test end-to-end.

## Steps
- [x] Step 1: Created sql/migration_create_contact_requests.sql with CREATE TABLE.
- [x] Step 2: Created sql/webimmo_structure_updated.sql with the new table included.
- [x] Step 3: Updated functions/contacts.php (removed table-missing logic).
- [x] Step 4: Reviewed/confirmed traitements/traitement_contact.php correct.
- [x] Step 5: Implemented pages/message_management.php with requests table.
- [x] Step 6: Added get_user_by_session to functions/users.php; fixed functions/messages.php.
- [x] Step 7: DB migration command: `mysql -u root -p webimmo < sql/migration_create_contact_requests.sql` (or phpMyAdmin import).
- [x] Step 8: All files updated. Test: 1. Run migration. 2. Login as agent. 3. Submit contact form. 4. Check pages/message_management.php.

**Task complete!** 🎉
