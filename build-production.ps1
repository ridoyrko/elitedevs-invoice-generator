# ============================================================================
# Production Build Script for EliteDevs Invoice Generator Plugin
# ============================================================================
# This script creates a clean production version of the plugin by:
# 1. Copying only production-ready files
# 2. Excluding development, test, and diagnostic files
# 3. Creating a properly named directory ready for manual ZIP creation
# ============================================================================

param(
    [string]$OutputDir = "../build/elitedevs-invoice-generator"
)

$ErrorActionPreference = "Stop"

Write-Host "`n================================================================" -ForegroundColor Cyan
Write-Host "     EliteDevs Invoice Generator - Production Builder" -ForegroundColor Cyan
Write-Host "================================================================`n" -ForegroundColor Cyan

# Get current directory (plugin root)
$sourceDir = Get-Location

Write-Host "Source Directory: $sourceDir" -ForegroundColor Gray
Write-Host "Output Directory: $OutputDir" -ForegroundColor Gray
Write-Host ""

# ============================================================================
# Step 1: Clean up old build
# ============================================================================
Write-Host "Cleaning up old build..." -ForegroundColor Yellow

if (Test-Path $OutputDir) {
    Remove-Item -Recurse -Force $OutputDir
    Write-Host "   [OK] Removed old build directory" -ForegroundColor Green
}

# ============================================================================
# Step 2: Create build directory
# ============================================================================
Write-Host "`nCreating build directory..." -ForegroundColor Yellow
New-Item -ItemType Directory -Path $OutputDir | Out-Null
Write-Host "   [OK] Created: $OutputDir" -ForegroundColor Green

# ============================================================================
# Step 3: Define files to include
# ============================================================================
$includeItems = @(
    # Core plugin files
    @{ Path = "elitedevs-invoice-generator.php"; Type = "File" },
    @{ Path = "uninstall.php"; Type = "File" },
    @{ Path = "README.md"; Type = "File" },
    @{ Path = "LICENSE"; Type = "File" },

    # Admin files
    @{ Path = "admin/views"; Type = "Directory" },

    # Assets
    @{ Path = "assets/admin"; Type = "Directory" },
    @{ Path = "assets/frontend"; Type = "Directory" },

    # Frontend files
    @{ Path = "frontend/views"; Type = "Directory" },

    # PHP source code
    @{ Path = "includes"; Type = "Directory" }
)

# ============================================================================
# Step 4: Copy files
# ============================================================================
Write-Host "`nCopying production files..." -ForegroundColor Yellow

$copiedCount = 0
$skippedCount = 0

foreach ($item in $includeItems) {
    $sourcePath = Join-Path $sourceDir $item.Path
    $destPath = Join-Path $OutputDir $item.Path

    if (Test-Path $sourcePath) {
        # Create parent directory if needed
        $destParent = Split-Path $destPath -Parent
        if (!(Test-Path $destParent)) {
            New-Item -ItemType Directory -Path $destParent -Force | Out-Null
        }

        # Copy file or directory
        if ($item.Type -eq "Directory") {
            Copy-Item -Path $sourcePath -Destination $destPath -Recurse -Force
            $fileCount = (Get-ChildItem -Path $destPath -Recurse -File).Count
            Write-Host "   [OK] $($item.Path) - $fileCount files" -ForegroundColor Green
        } else {
            Copy-Item -Path $sourcePath -Destination $destPath -Force
            Write-Host "   [OK] $($item.Path)" -ForegroundColor Green
        }

        $copiedCount++
    } else {
        Write-Host "   [WARN] Not found: $($item.Path)" -ForegroundColor Yellow
        $skippedCount++
    }
}

# ============================================================================
# Step 5: Display exclusions
# ============================================================================
Write-Host "`nExcluded from production:" -ForegroundColor Yellow
$excludedItems = @(
    ".git/",
    ".gitignore",
    ".gemini/ (documentation)",
    "build-production.ps1",
    "build-production.bat",
    "dist/",
    "build/",
    "node_modules/",
    "package.json",
    "package-lock.json",
    "*.log files",
    "*.tmp files"
)

foreach ($excluded in $excludedItems) {
    Write-Host "   - $excluded" -ForegroundColor Gray
}

# ============================================================================
# Step 6: Build complete - Ready for manual ZIP creation
# ============================================================================
Write-Host "`nBuild directory is ready for ZIP creation" -ForegroundColor Yellow
Write-Host "   You can now use WinRAR to create a ZIP file from the build folder" -ForegroundColor Gray
Write-Host "   Make sure to ZIP the 'elitedevs-invoice-generator' folder itself" -ForegroundColor Gray

# ============================================================================
# Step 7: Summary
# ============================================================================
Write-Host "`n================================================================" -ForegroundColor Cyan
Write-Host "                    BUILD COMPLETE!" -ForegroundColor Cyan
Write-Host "================================================================" -ForegroundColor Cyan

Write-Host "`nSummary:" -ForegroundColor White
Write-Host "   Items copied: $copiedCount" -ForegroundColor Green
if ($skippedCount -gt 0) {
    Write-Host "   Items skipped: $skippedCount" -ForegroundColor Yellow
}

$totalFiles = (Get-ChildItem -Path $OutputDir -Recurse -File).Count
$totalSize = (Get-ChildItem -Path $OutputDir -Recurse -File | Measure-Object -Property Length -Sum).Sum / 1MB

Write-Host "   Total files: $totalFiles" -ForegroundColor Cyan
Write-Host "   Total size: $([math]::Round($totalSize, 2)) MB" -ForegroundColor Cyan

Write-Host "`nOutput Location:" -ForegroundColor White
Write-Host "   Build folder: $OutputDir" -ForegroundColor Cyan
Write-Host "   Ready for manual ZIP creation with WinRAR" -ForegroundColor Cyan

Write-Host "`n[SUCCESS] Production build is ready for distribution!`n" -ForegroundColor Green

# ============================================================================
# Step 8: Verification checklist
# ============================================================================
Write-Host "Next Steps:" -ForegroundColor Yellow
Write-Host "   1. Use WinRAR to create a ZIP from: $OutputDir" -ForegroundColor Gray
Write-Host "   2. Name the ZIP file: elitedevs-invoice-generator.zip" -ForegroundColor Gray
Write-Host "   3. Test the ZIP on a clean WordPress installation" -ForegroundColor Gray
Write-Host "`nPre-Distribution Checklist:" -ForegroundColor Yellow
Write-Host "   [ ] Verify plugin activates without errors" -ForegroundColor Gray
Write-Host "   [ ] Verify admin menu appears correctly" -ForegroundColor Gray
Write-Host "   [ ] Test invoice creation (frontend form)" -ForegroundColor Gray
Write-Host "   [ ] Test invoice management (admin panel)" -ForegroundColor Gray
Write-Host "   [ ] Test PDF generation" -ForegroundColor Gray
Write-Host "   [ ] Test quick status changes" -ForegroundColor Gray
Write-Host "   [ ] Test access control (non-admin users)" -ForegroundColor Gray
Write-Host "   [ ] Check browser console for errors" -ForegroundColor Gray
Write-Host "   [ ] Verify revenue calculation is correct" -ForegroundColor Gray
Write-Host "   [ ] Test plugin deactivation" -ForegroundColor Gray
Write-Host ""
