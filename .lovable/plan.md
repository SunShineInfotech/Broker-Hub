# TrackDesk UI implementation plan

## What will be built
- Replace the template home screen with a polished, responsive TrackDesk CRM workspace for Indian builders and brokers.
- Use the supplied static property image only where a photo is useful; do not generate imagery or add backend/API behavior.
- Add a dashboard, working CRM navigation, realistic local sample records, responsive lists, and focused UI flows for leads, properties, and follow-ups.
- Provide shared interactions such as search, filters, CSV export, add/edit dialogs, transfer/share actions, theme switching, and confirmation/toast feedback.

## Technical approach
- Keep the existing TanStack Start entry route and use local React state for the mock experience.
- Define the navy, gold, teal, and neutral palette as semantic CSS tokens; use the existing shadcn controls where suitable.
- Validate the finished interface in the preview, update route metadata, run the relevant app test, and commit the changes.
