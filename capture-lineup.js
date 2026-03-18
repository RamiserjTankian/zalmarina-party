import puppeteer from 'puppeteer';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

(async () => {
  console.log('Launching browser...');
  const browser = await puppeteer.launch({
    headless: true,
    args: ['--no-sandbox', '--disable-setuid-sandbox']
  });

  try {
    const page = await browser.newPage();
    
    // Set viewport size
    await page.setViewport({ width: 1200, height: 1600 });
    
    console.log('Navigating to https://zalmarina.party...');
    await page.goto('https://zalmarina.party', {
      waitUntil: 'networkidle2',
      timeout: 30000
    });
    
    console.log('Page loaded, waiting for content...');
    
    // Wait a bit for any animations or lazy loading
    await new Promise(resolve => setTimeout(resolve, 2000));
    
    // Try to find the "También en el lineup" section
    console.log('Looking for "También en el lineup" section...');
    
    // Wait for the lineup section to be visible
    const lineupSectionExists = await page.evaluate(() => {
      const elements = Array.from(document.querySelectorAll('p'));
      return elements.some(el => el.textContent.includes('También en el lineup'));
    });
    
    if (!lineupSectionExists) {
      console.log('Warning: Could not find "También en el lineup" text on page');
    } else {
      console.log('Found "También en el lineup" section');
    }
    
    // Scroll to the lineup section
    const scrollResult = await page.evaluate(() => {
      const elements = Array.from(document.querySelectorAll('p'));
      const targetElement = elements.find(el => el.textContent.includes('También en el lineup'));
      if (targetElement) {
        // Find the parent div that contains the timeline (has padding-left: 28px)
        let container = targetElement.nextElementSibling;
        if (container) {
          container.scrollIntoView({ behavior: 'smooth', block: 'center' });
          return { found: true, hasContainer: true };
        }
        targetElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return { found: true, hasContainer: false };
      }
      return { found: false };
    });
    
    console.log('Scroll result:', scrollResult);
    
    // Wait for scroll to complete
    await new Promise(resolve => setTimeout(resolve, 1500));
    
    // Take a screenshot of the specific section
    console.log('Capturing screenshot...');
    
    // Find the element and capture it with more context
    const screenshotTaken = await page.evaluate(() => {
      const elements = Array.from(document.querySelectorAll('p'));
      const targetElement = elements.find(el => el.textContent.includes('También en el lineup'));
      if (targetElement) {
        // Get the container div that has the timeline
        const container = targetElement.nextElementSibling;
        if (container) {
          const rect = container.getBoundingClientRect();
          return {
            x: rect.x,
            y: rect.y - 50, // Include the "También en el lineup" text
            width: rect.width,
            height: rect.height + 70
          };
        }
      }
      return null;
    });
    
    if (screenshotTaken) {
      console.log('Found timeline container, capturing specific area...');
      const screenshot = await page.screenshot({
        clip: {
          x: Math.max(0, screenshotTaken.x - 10),
          y: Math.max(0, screenshotTaken.y),
          width: Math.min(screenshotTaken.width + 20, 1200),
          height: Math.min(screenshotTaken.height, 1200)
        }
      });
      
      const outputPath = path.join(__dirname, 'lineup-section-screenshot.png');
      fs.writeFileSync(outputPath, screenshot);
      console.log(`Screenshot saved to: ${outputPath}`);
    } else {
      console.log('Could not find timeline container, taking wider screenshot...');
      // Try to capture the lineup section by ID
      const element = await page.$('#lineup');
      if (element) {
        await element.screenshot({ 
          path: path.join(__dirname, 'lineup-section-screenshot.png')
        });
        console.log('Captured #lineup section');
      } else {
        console.log('Taking full page screenshot as fallback...');
        await page.screenshot({ 
          path: path.join(__dirname, 'lineup-section-screenshot.png'),
          fullPage: true 
        });
      }
    }
    
  } catch (error) {
    console.error('Error:', error);
  } finally {
    await browser.close();
    console.log('Browser closed');
  }
})();
