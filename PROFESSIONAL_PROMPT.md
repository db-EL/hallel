# Hall-EL's — Professional Build Specification

Build a fully responsive designer portfolio and creative commerce platform called **Hall-EL's** using **PHP, MySQL, HTML, CSS, and JavaScript**.

## Core platform requirements
- Responsive public homepage with a featured image section
- Portfolio gallery with detailed work pages
- Designer dashboard for profile management, post management, comments, and analytics
- Modern engagement system with likes, comments, work views, and profile views
- Real payment integration using **Paystack hosted checkout**
- Dashboard analytics for likes, views, profile viewers, and successful payments

## Payment requirements
- Each paid work should display a secure purchase card on the work detail page
- Payment must be initialized from the server using the Paystack Transactions API
- Customers should be redirected to Paystack checkout and returned to a callback page after payment
- The application must verify the transaction on return and also support webhook confirmation
- Each successful payment must be stored in the database and shown in the designer dashboard
- Keep platform commission and designer share values in the payment record for reporting

## Recommended UX
- Use a clean dark interface with orange accents
- Keep forms simple and readable across desktop, tablet, and mobile
- Surface social proof with visible likes, comments, and view counts
- Show success and error states clearly during payment and engagement actions

## Operational notes
- Store payment keys in the database settings table or environment-safe config values
- Never expose secret keys in frontend code
- Verify payment status server-side before treating a transaction as successful
- Add a public webhook endpoint when deploying the project live
