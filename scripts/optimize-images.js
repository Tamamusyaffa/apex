/**
 * One-off helper to optimise uploaded photos for the web.
 * Usage: npm run optimize-images
 *
 * Existing uploads are replaced with resized, progressive JPEG files.
 * Keep original masters outside public/uploads if you need to re-crop them.
 */
const fs = require('fs');
const path = require('path');
const sharp = require('sharp');

const uploadsDir = path.join(__dirname, '..', 'public', 'uploads');
const maxWidth = 1600;
const quality = 80;

function findImages(dir) {
    const files = [];

    for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
        const fullPath = path.join(dir, entry.name);

        if (entry.isDirectory()) {
            files.push(...findImages(fullPath));
        } else if (/\.(jpe?g|png)$/i.test(entry.name)) {
            files.push(fullPath);
        }
    }

    return files;
}

async function main() {
    for (const source of findImages(uploadsDir)) {
        const target = source.replace(/\.(jpe?g|png)$/i, '.jpg');
        const temp = `${target}.tmp`;

        try {
            const before = fs.statSync(source).size;
            await sharp(source)
                .rotate()
                .resize({ width: maxWidth, withoutEnlargement: true })
                .jpeg({ quality, progressive: true, mozjpeg: true })
                .toFile(temp);

            fs.renameSync(temp, target);

            if (target !== source && fs.existsSync(source)) {
                fs.unlinkSync(source);
            }

            const after = fs.statSync(target).size;
            const saved = Math.round((1 - after / before) * 100);
            console.log(`Optimised ${path.relative(uploadsDir, target)} (${saved}% smaller)`);
        } catch (error) {
            console.error(`Failed ${path.relative(uploadsDir, source)}: ${error.message}`);

            if (fs.existsSync(temp)) {
                fs.unlinkSync(temp);
            }
        }
    }
}

main();
