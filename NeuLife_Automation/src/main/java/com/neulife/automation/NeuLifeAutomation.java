package com.neulife.automation;

import io.github.bonigarcia.wdm.WebDriverManager;
import org.openqa.selenium.By;
import org.openqa.selenium.WebDriver;
import org.openqa.selenium.chrome.ChromeDriver;
import org.openqa.selenium.support.ui.ExpectedConditions;
import org.openqa.selenium.support.ui.Select;
import org.openqa.selenium.support.ui.WebDriverWait;

import java.time.Duration;

public class NeuLifeAutomation {

    private WebDriver driver;
    private WebDriverWait wait;

    public void setUp() {
        log("Setting up browser...");
        WebDriverManager.chromedriver().setup();
        driver = new ChromeDriver();
        driver.manage().window().maximize();
        wait = new WebDriverWait(driver, Duration.ofSeconds(10));
        log("Browser opened and maximized.");
    }

    public WebDriver getDriver() {
        return driver;
    }

    public void tearDown() {
        if (driver != null) {
            driver.quit();
            log("Browser closed.");
        }
    }

    public void register() {
        try {
            log("Navigating to registration page...");
            driver.get("http://127.0.0.1:8000/register");

            log("Filling registration form...");
            driver.findElement(By.name("name")).sendKeys("Test User");
            driver.findElement(By.name("email")).sendKeys("testuser@example.com");
            driver.findElement(By.name("password")).sendKeys("Password123!");
            driver.findElement(By.name("password_confirmation")).sendKeys("Password123!");

            log("Submitting registration form...");
            driver.findElement(By.cssSelector("button[type='submit']")).click();

            log("Waiting for registration confirmation...");
            wait.until(ExpectedConditions.urlContains("home"));
            log("Registration successful!");
        } catch (Exception e) {
            log("Automation failed: " + e.getMessage());
        }
    }

    public void login() {
        try {
            log("Navigating to login page...");
            driver.get("http://127.0.0.1:8000/login");

            log("Filling login form...");
            driver.findElement(By.name("email")).sendKeys("testuser@example.com");
            driver.findElement(By.name("password")).sendKeys("Password123!");

            log("Submitting login form...");
            driver.findElement(By.cssSelector("button[type='submit']")).click();

            log("Waiting for login confirmation...");
            wait.until(ExpectedConditions.urlContains("home"));
            log("Login successful!");
        } catch (Exception e) {
            log("Login failed: " + e.getMessage());
        }
    }

    public void addToCart() {
    try {
        log("Navigating to shop page...");
        driver.get("http://127.0.0.1:8000/shop");

        log("Adding item to cart...");

        // Find the "Add to Cart" button inside a form
        driver.findElement(By.xpath("//form[.//button[contains(text(),'Add to Cart')]]//button")).click();

        log("Item added to cart!");

        // Optional: wait until cart page link appears or some confirmation
        Thread.sleep(1000); // small wait to ensure the action completes
    } catch (Exception e) {
        log("Add to cart failed: " + e.getMessage());
    }
}
    public void openCart() {
        try {
            log("Opening cart page...");
            driver.get("http://127.0.0.1:8000/cart");
            log("Cart opened!");
        } catch (Exception e) {
            log("Open cart failed: " + e.getMessage());
        }
    }

public void proceedToCheckout() {
    try {
        log("Opening cart page...");
        driver.get("http://127.0.0.1:8000/cart");

        log("Proceeding to checkout...");

        // Click the "Proceed to Checkout" link by its text
        driver.findElement(By.xpath("//a[contains(text(),'Proceed to Checkout')]")).click();

        // Wait until the URL contains "checkout"
        wait.until(ExpectedConditions.urlContains("/checkout"));

        log("Checkout page opened!");
    } catch (Exception e) {
        log("Proceed to checkout failed: " + e.getMessage());
    }
}




    public void secureCheckout() {
        try {
            log("Filling checkout details...");
            driver.findElement(By.name("full_name")).sendKeys("Test User");
            driver.findElement(By.name("address")).sendKeys("123 Test St");
            driver.findElement(By.name("phone")).sendKeys("09123456789");

            // Example: selecting card payment
            driver.findElement(By.id("card")).click();
            // Name on Card
            driver.findElement(By.id("name_on_card")).sendKeys("Test User");
            driver.findElement(By.name("card_number")).sendKeys("4111111111111111");
            driver.findElement(By.name("cvc")).sendKeys("123");
             // Expiry Month
            Select monthSelect = new Select(driver.findElement(By.id("expiry_month")));
            monthSelect.selectByValue("12");
             // Expiry Year
            Select yearSelect = new Select(driver.findElement(By.id("expiry_year")));
            yearSelect.selectByValue("2030");

            log("Checkout details filled!");
        } catch (Exception e) {
            log("Secure checkout failed: " + e.getMessage());
        }
    }

    public void placeOrder() {
        try {
            log("Placing order...");
            driver.findElement(By.id("place-order-btn")).click();
            wait.until(ExpectedConditions.urlContains("confirmation"));
            log("Order placed successfully!");
        } catch (Exception e) {
            log("Place order failed: " + e.getMessage());
        }
    }

    public void viewOrderHistory() {
        try {
            log("Navigating to order history...");
            driver.get("http://127.0.0.1:8000/orders");
            log("Order history opened!");
        } catch (Exception e) {
            log("View order history failed: " + e.getMessage());
        }
    }

    public void runAutomation() throws InterruptedException {
        register();
        login();
        addToCart();
        openCart();
        proceedToCheckout();
        secureCheckout();
        placeOrder();
        viewOrderHistory();
    }

    // --- Utility log method ---
    private void log(String message) {
        System.out.println("[LOG] " + message);
    }

    public static void main(String[] args) throws InterruptedException {
        NeuLifeAutomation automation = new NeuLifeAutomation();
        automation.setUp();
        automation.runAutomation();
        automation.tearDown();
    }
}
