# GitHub Setup Guide

## Step 1: Create Repository on GitHub

1. Go to: https://github.com/new
2. Repository name: `hospital-information-system`
3. Description: `A web-based Hospital Information System built with PHP and MySQL`
4. Set to: **Public** (or Private if you prefer)
5. **DO NOT** check "Initialize this repository with a README"
6. Click "Create repository"

## Step 2: Push Your Code

After creating the repository on GitHub, run these commands:

```bash
cd "C:\Users\Grace\Documents\Hospital Information System"

git remote add origin https://github.com/DontAnnoyTheOrange/hospital-information-system.git

git branch -M main

git push -u origin main
```

## Step 3: Verify

Visit: https://github.com/DontAnnoyTheOrange/hospital-information-system

You should see all your files!

## Future Updates

When you make changes:

```bash
git add .
git commit -m "Update: describe your changes"
git push
```

## Troubleshooting

If you get authentication errors:
1. Use GitHub Desktop app, OR
2. Set up Personal Access Token at: https://github.com/settings/tokens
3. Use token as password when pushing
