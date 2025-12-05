#!/usr/bin/env node

const fs = require('fs');
const path = require('path');
const { execSync } = require('child_process');
const { select } = require('@inquirer/prompts');

const themesDir = path.join(__dirname, '..', 'wp', 'themes');
const distDir = path.join(__dirname, '..', 'dist');

// Get available themes (directories only with style.css)
function getAvailableThemes() {
  return fs.readdirSync(themesDir)
    .filter(f => {
      const fullPath = path.join(themesDir, f);
      return fs.statSync(fullPath).isDirectory() &&
             fs.existsSync(path.join(fullPath, 'style.css'));
    });
}

// Interactive theme selection
async function selectTheme(themes) {
  const choices = themes.map(theme => {
    const styleCss = fs.readFileSync(path.join(themesDir, theme, 'style.css'), 'utf8');
    const versionMatch = styleCss.match(/Version:\s*(.+)/i);
    const version = versionMatch ? versionMatch[1].trim() : '1.0.0';
    return {
      name: `${theme} (v${version})`,
      value: theme
    };
  });

  return await select({
    message: 'zip化するテーマを選択してください:',
    choices
  });
}

// Create zip file
function createZip(themeName) {
  const themeDir = path.join(themesDir, themeName);

  // Create dist directory if not exists
  if (!fs.existsSync(distDir)) {
    fs.mkdirSync(distDir, { recursive: true });
  }

  // Get version from style.css
  const styleCss = fs.readFileSync(path.join(themeDir, 'style.css'), 'utf8');
  const versionMatch = styleCss.match(/Version:\s*(.+)/i);
  const version = versionMatch ? versionMatch[1].trim() : '1.0.0';

  // Create zip filename
  const zipFileName = `${themeName}-${version}.zip`;
  const zipFilePath = path.join(distDir, zipFileName);

  // Remove existing zip if exists
  if (fs.existsSync(zipFilePath)) {
    fs.unlinkSync(zipFilePath);
  }

  console.log(`\nテーマをパッケージ化中: ${themeName} v${version}`);

  try {
    const isWindows = process.platform === 'win32';

    if (isWindows) {
      execSync(
        `powershell -Command "Compress-Archive -Path '${themeDir}\\*' -DestinationPath '${zipFilePath}' -Force"`,
        { stdio: 'inherit' }
      );
    } else {
      execSync(
        `cd "${themesDir}" && zip -r "${zipFilePath}" "${themeName}" -x "*.DS_Store" -x "*__MACOSX*"`,
        { stdio: 'inherit' }
      );
    }

    console.log(`\n作成完了: dist/${zipFileName}`);
    console.log(`サイズ: ${(fs.statSync(zipFilePath).size / 1024).toFixed(2)} KB`);
  } catch (error) {
    console.error('エラー:', error.message);
    process.exit(1);
  }
}

// Main
async function main() {
  const themes = getAvailableThemes();

  if (themes.length === 0) {
    console.error('エラー: wp/themes/ にテーマが見つかりません');
    process.exit(1);
  }

  let themeName = process.argv[2];

  // If no argument provided, show interactive selection
  if (!themeName) {
    if (themes.length === 1) {
      themeName = themes[0];
      console.log(`テーマを使用: ${themeName}`);
    } else {
      themeName = await selectTheme(themes);
    }
  }

  // Validate theme exists
  if (!themes.includes(themeName)) {
    console.error(`エラー: テーマ "${themeName}" が見つかりません`);
    console.error('利用可能なテーマ:', themes.join(', '));
    process.exit(1);
  }

  createZip(themeName);
}

main();
