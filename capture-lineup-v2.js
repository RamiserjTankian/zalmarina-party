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
    await page.setViewport({ width: 1400, height: 2000 });
    
    console.log('Navigating to https://zalmarina.party...');
    await page.goto('https://zalmarina.party', {
      waitUntil: 'networkidle2',
      timeout: 30000
    });
    
    console.log('Page loaded, waiting for content...');
    await new Promise(resolve => setTimeout(resolve, 3000));
    
    // Get information about the lineup section
    const lineupInfo = await page.evaluate(() => {
      // Find the "También en el lineup" text
      const allParagraphs = Array.from(document.querySelectorAll('p'));
      const targetP = allParagraphs.find(el => el.textContent.includes('También en el lineup'));
      
      if (!targetP) {
        return { found: false };
      }
      
      // Get the next sibling which should be the timeline container
      const timelineContainer = targetP.nextElementSibling;
      
      if (!timelineContainer) {
        return { found: true, hasTimeline: false };
      }
      
      // Get bounding boxes
      const pRect = targetP.getBoundingClientRect();
      const containerRect = timelineContainer.getBoundingClientRect();
      
      // Scroll to center the section
      const centerY = pRect.top + window.scrollY - (window.innerHeight / 2) + (containerRect.height / 2);
      window.scrollTo({ top: centerY, behavior: 'smooth' });
      
      return {
        found: true,
        hasTimeline: true,
        pRect: {
          x: pRect.x,
          y: pRect.y,
          width: pRect.width,
          height: pRect.height,
          top: pRect.top
        },
        containerRect: {
          x: containerRect.x,
          y: containerRect.y,
          width: containerRect.width,
          height: containerRect.height,
          top: containerRect.top
        },
        scrollY: window.scrollY
      };
    });
    
    console.log('Lineup info:', JSON.stringify(lineupInfo, null, 2));
    
    // Wait for scroll
    await new Promise(resolve => setTimeout(resolve, 1500));
    
    if (lineupInfo.found && lineupInfo.hasTimeline) {
      // Get updated positions after scroll
      const updatedInfo = await page.evaluate(() => {
        const allParagraphs = Array.from(document.querySelectorAll('p'));
        const targetP = allParagraphs.find(el => el.textContent.includes('También en el lineup'));
        const timelineContainer = targetP?.nextElementSibling;
        
        if (!targetP || !timelineContainer) return null;
        
        const pRect = targetP.getBoundingClientRect();
        const containerRect = timelineContainer.getBoundingClientRect();
        
        return {
          pRect: {
            x: pRect.x,
            y: pRect.y,
            width: pRect.width,
            height: pRect.height
          },
          containerRect: {
            x: containerRect.x,
            y: containerRect.y,
            width: containerRect.width,
            height: containerRect.height
          }
        };
      });
      
      console.log('Updated info after scroll:', JSON.stringify(updatedInfo, null, 2));
      
      if (updatedInfo) {
        // Calculate the clip region to include both the title and the timeline
        const minY = Math.min(updatedInfo.pRect.y, updatedInfo.containerRect.y);
        const maxY = Math.max(
          updatedInfo.pRect.y + updatedInfo.pRect.height,
          updatedInfo.containerRect.y + updatedInfo.containerRect.height
        );
        const minX = Math.min(updatedInfo.pRect.x, updatedInfo.containerRect.x);
        const maxX = Math.max(
          updatedInfo.pRect.x + updatedInfo.pRect.width,
          updatedInfo.containerRect.x + updatedInfo.containerRect.width
        );
        
        const clip = {
          x: Math.max(0, minX - 30),
          y: Math.max(0, minY - 20),
          width: Math.min(maxX - minX + 60, 1400),
          height: Math.min(maxY - minY + 40, 2000)
        };
        
        console.log('Capturing with clip:', clip);
        
        const screenshot = await page.screenshot({ clip });
        const outputPath = path.join(__dirname, 'lineup-section-screenshot.png');
        fs.writeFileSync(outputPath, screenshot);
        console.log(`Screenshot saved to: ${outputPath}`);
      }
    } else {
      console.log('Could not find timeline section, taking full page screenshot...');
      await page.screenshot({ 
        path: path.join(__dirname, 'lineup-section-screenshot.png'),
        fullPage: true 
      });
    }
    
  } catch (error) {
    console.error('Error:', error);
  } finally {
    await browser.close();
    console.log('Browser closed');
  }
})();
