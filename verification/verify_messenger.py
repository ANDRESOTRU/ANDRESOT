from playwright.sync_api import sync_playwright

def verify_messenger():
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)
        context = browser.new_context()
        page = context.new_page()

        # 1. Login
        print("Navigating to login...")
        page.goto("http://localhost:8000")

        # Ensure we are on login tab
        page.click("#tab-login")

        print("Logging in as user1...")
        page.fill("#login-username", "user1")
        page.fill("#login-password", "password")
        page.click("button[type=submit]")

        # Wait for app container to be visible
        page.wait_for_selector("#app-container", state="visible")

        # 2. Select User to chat
        print("Selecting user2...")
        # Wait for users list to populate (it's async)
        page.wait_for_selector(".user-item")

        # Click on user2
        # Note: We need to find the element containing text "user2"
        user_element = page.locator(".user-item", has_text="user2")
        if user_element.count() > 0:
            user_element.click()
        else:
            print("User2 not found in list")
            # If user2 isn't there, maybe create it via API?
            # But we did register user2 in the curl steps.

        # Wait for chat header to appear
        page.wait_for_selector("#chat-header", state="visible")

        # 3. Send a message
        print("Sending message from UI...")
        test_msg = "Message from Playwright"
        page.fill("#message-input", test_msg)
        page.click("#message-form button")

        # 4. Verify message appears
        page.wait_for_selector(f".message.sent:has-text('{test_msg}')")

        # 5. Take screenshot
        print("Taking screenshot...")
        page.screenshot(path="verification/messenger_ui.png")

        browser.close()

if __name__ == "__main__":
    verify_messenger()
