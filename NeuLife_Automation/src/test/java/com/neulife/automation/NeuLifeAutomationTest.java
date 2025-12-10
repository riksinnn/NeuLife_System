package com.neulife.automation;

import org.junit.jupiter.api.AfterAll;
import org.junit.jupiter.api.BeforeAll;
import org.junit.jupiter.api.Test;

import static org.junit.jupiter.api.Assertions.assertTrue;

public class NeuLifeAutomationTest {

    private static NeuLifeAutomation automation;

    @BeforeAll
    public static void setup() {
        automation = new NeuLifeAutomation();
        automation.setUp();
    }

    @AfterAll
    public static void tearDown() {
        automation.tearDown();
    }

    @Test
    public void testFullAutomationFlow() throws InterruptedException {
        automation.runAutomation(); // Full flow
        assertTrue(automation.getDriver() == null || automation.getDriver().getCurrentUrl().contains("confirmation"));
    }

    @Test
    public void testIndividualSteps() throws InterruptedException {
        automation.register();
        automation.login();
        automation.addToCart();
        automation.openCart();
        automation.proceedToCheckout();
        automation.secureCheckout();
        automation.placeOrder();
        automation.viewOrderHistory();

        assertTrue(automation.getDriver() == null || automation.getDriver().getCurrentUrl().contains("confirmation"));
    }
}

             