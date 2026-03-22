# Vercel Deployment Guide

## Problem
Vercel ne podržava MySQL bazu podataka, samo serverless funkcije.

## Rešenja

### 1. Vercel + Supabase (Preporučeno)
- Supabase nudi besplatnu PostgreSQL bazu
- Kompatibilno sa Vercel-om
- API ključeve možeš koristiti u PHP

### 2. Vercel + PlanetScale
- MySQL kompatibilna baza
- Besplatan plan za male projekte
- Radi sa Vercel-om

### 3. Netlify + Eksterni hosting
- Frontend na Netlify/Vercel
- Backend na Render/Heroku (sa MySQL)

### 4. Render.com (Ceo projekat)
- Podržava PHP i MySQL
- Besplatan plan
- Jednostavno deployment

## Brza opcija: Render.com

1. Idi na render.com
2. Kreiraj "Web Service"
3. Connect GitHub repo
4. Postavi environment variables:
   - DATABASE_URL
   - SMTP_USERNAME
   - SMTP_PASSWORD
5. Deploy!

## PHP prilagođen za Vercel

Potrebno je zameniti mysqli konekciju sa API pozivima.
