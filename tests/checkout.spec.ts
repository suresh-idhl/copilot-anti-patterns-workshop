import { test, expect } from '@playwright/test';

test('user can checkout', async ({ page }) => {
  await page.goto('/');

  await page.click('text=Add to cart'); // BUG: too generic
  await page.click('text=View cart');   // may match wrong element

  await page.click('text=Checkout');

  // BUG: no assertion on totals or confirmation copy
  await expect(page).toHaveURL(/\/checkout/);
});
