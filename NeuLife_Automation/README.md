# NeuLife Automation

This project contains Selenium automation scripts for testing the NeuLife e-commerce website.

## Prerequisites

- Java 11 or higher
- Maven 3.6 or higher
- Chrome browser installed
- NeuLife application running on `http://localhost/NeuLife/public`

## Setup

1. Ensure the NeuLife Laravel application is running in your XAMPP environment at `http://localhost/NeuLife/public`

2. Clone or navigate to the NeuLife_Automation directory

3. Install dependencies:
   ```bash
   mvn clean install
   ```

## Running the Automation

### Option 1: Run as JUnit Test

```bash
mvn test
```

This will run the `NeuLifeAutomationTest.java` class.

### Option 2: Run as Standalone Application

```bash
mvn exec:java -Dexec.mainClass="com.neulife.automation.NeuLifeAutomation"
```

This will run the `NeuLifeAutomation.java` main class.

## What the Automation Does

The automation script performs the following steps:

1. **Register**: Creates a new user account with test data
2. **Login**: Logs in with the newly created account
3. **Add to Cart**: Adds the first available product to the shopping cart
4. **Open Your Cart**: Navigates to the cart page
5. **Proceed to Checkout**: Initiates the checkout process
6. **Secure Checkout**: Selects Cash on Delivery and fills in billing/shipping information
7. **Place Order**: Submits the order
8. **View Order History**: Navigates to the order history page

## Test Data

The automation uses the following test data:
- Full Name: Test User
- Email: testuser{timestamp}@example.com (unique for each run)
- Password: password123
- Address: 123 Test Street, Test City
- Phone: 09123456789
- Postal Code: 1234

## Notes

- The automation assumes there is at least one product available in the shop with stock > 0
- Make sure the NeuLife application database is set up and accessible
- The automation uses Chrome WebDriver managed automatically by WebDriverManager
- Screenshots or additional logging can be added for debugging purposes

## Troubleshooting

- If the automation fails, check that the NeuLife application is running and accessible
- Ensure no firewall or security settings are blocking the automation
- Check the console output for detailed error messages
- The automation includes waits for elements, but very slow networks might require increasing timeout values
