/**
 * Service Worker for Inventory Management System PWA
 * Handles offline caching and network requests
 */

const CACHE_NAME = 'inventory-system-v1';
const OFFLINE_CACHE = 'inventory-offline-v1';
const API_CACHE = 'inventory-api-v1';

// Assets to cache on install
const STATIC_ASSETS = [
  '/',
  '/index.php',
  '/admin.php',
  '/home.php',
  '/libs/css/main.css',
  '/shop/assets/css/style.css',
  '/libs/js/functions.js',
  'https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css',
  'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
  'https://cdn.jsdelivr.net/npm/chart.js'
];

// Install event - cache static assets
self.addEventListener('install', (event) => {
  console.log('[Service Worker] Installing...');
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => {
      console.log('[Service Worker] Caching static assets');
      return cache.addAll(STATIC_ASSETS).catch((err) => {
        console.log('[Service Worker] Cache addAll error:', err);
        // Continue even if some files fail to cache
        return Promise.resolve();
      });
    })
  );
  self.skipWaiting(); // Activate immediately
});

// Activate event - clean up old caches
self.addEventListener('activate', (event) => {
  console.log('[Service Worker] Activating...');
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cacheName) => {
          if (cacheName !== CACHE_NAME && cacheName !== OFFLINE_CACHE && cacheName !== API_CACHE) {
            console.log('[Service Worker] Deleting old cache:', cacheName);
            return caches.delete(cacheName);
          }
        })
      );
    })
  );
  return self.clients.claim(); // Take control of all pages
});

// Fetch event - serve from cache when offline
self.addEventListener('fetch', (event) => {
  const { request } = event;
  const url = new URL(request.url);

  // Skip cross-origin requests
  if (url.origin !== location.origin && !url.href.startsWith('http://localhost')) {
    return;
  }

  // Handle API requests (AJAX)
  if (request.url.includes('/ajax/') || request.url.includes('api')) {
    event.respondWith(handleApiRequest(request));
    return;
  }

  // Handle page requests
  if (request.method === 'GET') {
    event.respondWith(handlePageRequest(request));
  } else {
    // For POST/PUT/DELETE, try network first, queue if offline
    event.respondWith(handleMutationRequest(request));
  }
});

/**
 * Handle API requests - network first, cache fallback
 */
async function handleApiRequest(request) {
  try {
    // Try network first
    const response = await fetch(request);
    
    // Cache successful GET responses
    if (request.method === 'GET' && response.ok) {
      const cache = await caches.open(API_CACHE);
      cache.put(request, response.clone());
    }
    
    return response;
  } catch (error) {
    console.log('[Service Worker] Network failed, trying cache:', request.url);
    
    // Try cache
    const cachedResponse = await caches.match(request);
    if (cachedResponse) {
      return cachedResponse;
    }
    
    // Return offline response for API calls
    return new Response(
      JSON.stringify({ 
        offline: true, 
        message: 'You are offline. This request will be synced when connection is restored.',
        cached: false 
      }),
      {
        status: 503,
        statusText: 'Service Unavailable',
        headers: { 'Content-Type': 'application/json' }
      }
    );
  }
}

/**
 * Handle page requests - cache first, network fallback
 */
async function handlePageRequest(request) {
  // Try cache first
  const cachedResponse = await caches.match(request);
  if (cachedResponse) {
    return cachedResponse;
  }

  try {
    // Try network
    const response = await fetch(request);
    
    // Cache the response
    if (response.ok) {
      const cache = await caches.open(CACHE_NAME);
      cache.put(request, response.clone());
    }
    
    return response;
  } catch (error) {
    console.log('[Service Worker] Offline, serving cached page');
    
    // Return offline page if available
    const offlinePage = await caches.match('/offline.html');
    if (offlinePage) {
      return offlinePage;
    }
    
    // Fallback to cached index
    return caches.match('/index.php') || caches.match('/');
  }
}

/**
 * Handle mutation requests (POST/PUT/DELETE) - network first, queue if offline
 */
async function handleMutationRequest(request) {
  try {
    // Try network first
    const response = await fetch(request);
    return response;
  } catch (error) {
    console.log('[Service Worker] Offline, request will be queued:', request.url);
    
    // Queue the request for later sync
    await queueRequest(request);
    
    // Return success response so UI can continue
    return new Response(
      JSON.stringify({ 
        queued: true, 
        message: 'Request queued for sync when online',
        offline: true 
      }),
      {
        status: 202,
        statusText: 'Accepted',
        headers: { 'Content-Type': 'application/json' }
      }
    );
  }
}

/**
 * Queue request for later sync
 */
async function queueRequest(request) {
  // This will be handled by the sync manager in the main app
  // Service worker just indicates it should be queued
  return Promise.resolve();
}

// Background sync event
self.addEventListener('sync', (event) => {
  if (event.tag === 'sync-queued-requests') {
    console.log('[Service Worker] Background sync triggered');
    event.waitUntil(syncQueuedRequests());
  }
});

/**
 * Sync queued requests when back online
 */
async function syncQueuedRequests() {
  // This will be called by the sync manager
  // Service worker coordinates with the main app
  console.log('[Service Worker] Syncing queued requests...');
  return Promise.resolve();
}

// Message event - communication with main app
self.addEventListener('message', (event) => {
  if (event.data && event.data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  }
  
  if (event.data && event.data.type === 'CACHE_URLS') {
    event.waitUntil(
      caches.open(CACHE_NAME).then((cache) => {
        return cache.addAll(event.data.urls);
      })
    );
  }
});
