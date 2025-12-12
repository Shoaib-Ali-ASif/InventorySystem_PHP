/**
 * Offline Manager for Inventory Management System
 * Handles offline operations, local storage, and sync
 */

class OfflineManager {
  constructor() {
    this.dbName = 'InventorySystemDB';
    this.dbVersion = 1;
    this.db = null;
    this.syncQueue = [];
    this.isOnline = navigator.onLine;
    this.syncInProgress = false;
    
    this.init();
  }

  /**
   * Initialize IndexedDB and event listeners
   */
  async init() {
    await this.initDB();
    this.setupEventListeners();
    this.loadSyncQueue();
    
    // Try to sync on startup if online
    if (this.isOnline) {
      this.syncQueuedOperations();
    }
  }

  /**
   * Initialize IndexedDB
   */
  initDB() {
    return new Promise((resolve, reject) => {
      const request = indexedDB.open(this.dbName, this.dbVersion);

      request.onerror = () => {
        console.error('[OfflineManager] IndexedDB error:', request.error);
        reject(request.error);
      };

      request.onsuccess = () => {
        this.db = request.result;
        console.log('[OfflineManager] IndexedDB initialized');
        resolve(this.db);
      };

      request.onupgradeneeded = (event) => {
        const db = event.target.result;

        // Create object stores
        if (!db.objectStoreNames.contains('sales')) {
          const salesStore = db.createObjectStore('sales', { keyPath: 'id', autoIncrement: true });
          salesStore.createIndex('timestamp', 'timestamp', { unique: false });
          salesStore.createIndex('synced', 'synced', { unique: false });
        }

        if (!db.objectStoreNames.contains('products')) {
          const productsStore = db.createObjectStore('products', { keyPath: 'id', autoIncrement: true });
          productsStore.createIndex('product_id', 'product_id', { unique: false });
          productsStore.createIndex('synced', 'synced', { unique: false });
        }

        if (!db.objectStoreNames.contains('orders')) {
          const ordersStore = db.createObjectStore('orders', { keyPath: 'id', autoIncrement: true });
          ordersStore.createIndex('order_id', 'order_id', { unique: false });
          ordersStore.createIndex('synced', 'synced', { unique: false });
        }

        if (!db.objectStoreNames.contains('invoices')) {
          const invoicesStore = db.createObjectStore('invoices', { keyPath: 'id', autoIncrement: true });
          invoicesStore.createIndex('invoice_id', 'invoice_id', { unique: false });
          invoicesStore.createIndex('synced', 'synced', { unique: false });
        }

        if (!db.objectStoreNames.contains('syncQueue')) {
          const syncStore = db.createObjectStore('syncQueue', { keyPath: 'id', autoIncrement: true });
          syncStore.createIndex('timestamp', 'timestamp', { unique: false });
          syncStore.createIndex('synced', 'synced', { unique: false });
          syncStore.createIndex('operation', 'operation', { unique: false });
        }

        if (!db.objectStoreNames.contains('stockUpdates')) {
          const stockStore = db.createObjectStore('stockUpdates', { keyPath: 'id', autoIncrement: true });
          stockStore.createIndex('product_id', 'product_id', { unique: false });
          stockStore.createIndex('synced', 'synced', { unique: false });
        }
      };
    });
  }

  /**
   * Setup online/offline event listeners
   */
  setupEventListeners() {
    window.addEventListener('online', () => {
      console.log('[OfflineManager] Back online');
      this.isOnline = true;
      this.updateOnlineStatus(true);
      this.syncQueuedOperations();
    });

    window.addEventListener('offline', () => {
      console.log('[OfflineManager] Gone offline');
      this.isOnline = false;
      this.updateOnlineStatus(false);
    });

    // Periodic sync check
    setInterval(() => {
      if (this.isOnline && this.syncQueue.length > 0 && !this.syncInProgress) {
        this.syncQueuedOperations();
      }
    }, 30000); // Every 30 seconds
  }

  /**
   * Update UI to show online/offline status
   */
  updateOnlineStatus(isOnline) {
    const statusIndicator = document.getElementById('offline-status');
    if (statusIndicator) {
      statusIndicator.className = isOnline ? 'online' : 'offline';
      statusIndicator.innerHTML = isOnline 
        ? '<i class="fa fa-wifi"></i> Online' 
        : '<i class="fa fa-wifi-slash"></i> Offline';
    }

    // Show notification
    this.showNotification(
      isOnline ? 'Connection restored' : 'You are offline',
      isOnline ? 'Your changes will be synced automatically' : 'Changes will be saved locally and synced when online',
      isOnline ? 'success' : 'warning'
    );
  }

  /**
   * Show notification
   */
  showNotification(title, message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `offline-notification ${type}`;
    notification.innerHTML = `
      <div class="notification-content">
        <strong>${title}</strong>
        <div>${message}</div>
      </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
      notification.classList.add('fade-out');
      setTimeout(() => notification.remove(), 300);
    }, 5000);
  }

  /**
   * Queue an operation for sync
   */
  async queueOperation(operation) {
    const queueItem = {
      operation: operation.type, // 'add_sale', 'update_stock', 'create_order', etc.
      data: operation.data,
      endpoint: operation.endpoint,
      method: operation.method || 'POST',
      timestamp: new Date().toISOString(),
      synced: false,
      retries: 0
    };

    // Store in IndexedDB
    const transaction = this.db.transaction(['syncQueue'], 'readwrite');
    const store = transaction.objectStore('syncQueue');
    const request = store.add(queueItem);

    return new Promise((resolve, reject) => {
      request.onsuccess = () => {
        queueItem.id = request.result;
        this.syncQueue.push(queueItem);
        console.log('[OfflineManager] Operation queued:', queueItem);
        this.updateSyncStatus();
        resolve(queueItem);
      };
      request.onerror = () => {
        console.error('[OfflineManager] Failed to queue operation:', request.error);
        reject(request.error);
      };
    });
  }

  /**
   * Sync queued operations
   */
  async syncQueuedOperations() {
    if (this.syncInProgress || !this.isOnline || this.syncQueue.length === 0) {
      return;
    }

    this.syncInProgress = true;
    this.updateSyncStatus(true);

    const unsynced = this.syncQueue.filter(item => !item.synced);
    let successCount = 0;
    let failCount = 0;

    for (const item of unsynced) {
      try {
        const response = await fetch(item.endpoint, {
          method: item.method,
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: this.formatFormData(item.data)
        });

        if (response.ok) {
          // Mark as synced
          item.synced = true;
          await this.updateQueueItem(item);
          successCount++;
          console.log('[OfflineManager] Synced:', item.operation);
        } else {
          item.retries++;
          if (item.retries < 3) {
            await this.updateQueueItem(item);
          } else {
            // Too many retries, mark as failed
            item.failed = true;
            await this.updateQueueItem(item);
            failCount++;
          }
        }
      } catch (error) {
        console.error('[OfflineManager] Sync error:', error);
        item.retries++;
        if (item.retries < 3) {
          await this.updateQueueItem(item);
        } else {
          item.failed = true;
          await this.updateQueueItem(item);
          failCount++;
        }
      }
    }

    // Clean up synced items
    this.syncQueue = this.syncQueue.filter(item => !item.synced);
    await this.cleanupSyncedItems();

    this.syncInProgress = false;
    this.updateSyncStatus(false);

    if (successCount > 0) {
      this.showNotification(
        'Sync Complete',
        `Successfully synced ${successCount} operation(s)`,
        'success'
      );
    }

    if (failCount > 0) {
      this.showNotification(
        'Sync Warnings',
        `${failCount} operation(s) failed to sync. Please check and retry.`,
        'warning'
      );
    }
  }

  /**
   * Format data as form data
   */
  formatFormData(data) {
    const formData = new URLSearchParams();
    for (const key in data) {
      if (data.hasOwnProperty(key)) {
        formData.append(key, data[key]);
      }
    }
    return formData.toString();
  }

  /**
   * Update queue item in IndexedDB
   */
  async updateQueueItem(item) {
    const transaction = this.db.transaction(['syncQueue'], 'readwrite');
    const store = transaction.objectStore('syncQueue');
    return store.put(item);
  }

  /**
   * Load sync queue from IndexedDB
   */
  async loadSyncQueue() {
    const transaction = this.db.transaction(['syncQueue'], 'readonly');
    const store = transaction.objectStore('syncQueue');
    const request = store.getAll();

    return new Promise((resolve) => {
      request.onsuccess = () => {
        this.syncQueue = request.result.filter(item => !item.synced);
        console.log('[OfflineManager] Loaded', this.syncQueue.length, 'queued operations');
        this.updateSyncStatus();
        resolve(this.syncQueue);
      };
    });
  }

  /**
   * Clean up synced items
   */
  async cleanupSyncedItems() {
    const transaction = this.db.transaction(['syncQueue'], 'readwrite');
    const store = transaction.objectStore('syncQueue');
    const index = store.index('synced');
    const request = index.getAll(true); // Get all synced items

    return new Promise((resolve) => {
      request.onsuccess = () => {
        const syncedItems = request.result;
        syncedItems.forEach(item => {
          store.delete(item.id);
        });
        console.log('[OfflineManager] Cleaned up', syncedItems.length, 'synced items');
        resolve();
      };
    });
  }

  /**
   * Update sync status in UI
   */
  updateSyncStatus(syncing = false) {
    const syncIndicator = document.getElementById('sync-status');
    if (syncIndicator) {
      if (syncing) {
        syncIndicator.innerHTML = '<i class="fa fa-sync fa-spin"></i> Syncing...';
        syncIndicator.className = 'syncing';
      } else {
        const count = this.syncQueue.length;
        if (count > 0) {
          syncIndicator.innerHTML = `<i class="fa fa-clock"></i> ${count} pending`;
          syncIndicator.className = 'pending';
        } else {
          syncIndicator.innerHTML = '<i class="fa fa-check"></i> All synced';
          syncIndicator.className = 'synced';
        }
      }
    }
  }

  /**
   * Save sale locally
   */
  async saveSaleLocally(saleData) {
    const sale = {
      ...saleData,
      timestamp: new Date().toISOString(),
      synced: false
    };

    const transaction = this.db.transaction(['sales'], 'readwrite');
    const store = transaction.objectStore('sales');
    return store.add(sale);
  }

  /**
   * Save order locally
   */
  async saveOrderLocally(orderData) {
    const order = {
      ...orderData,
      timestamp: new Date().toISOString(),
      synced: false
    };

    const transaction = this.db.transaction(['orders'], 'readwrite');
    const store = transaction.objectStore('orders');
    return store.add(order);
  }

  /**
   * Save stock update locally
   */
  async saveStockUpdateLocally(productId, quantity, operation = 'update') {
    const update = {
      product_id: productId,
      quantity: quantity,
      operation: operation, // 'update', 'add', 'subtract'
      timestamp: new Date().toISOString(),
      synced: false
    };

    const transaction = this.db.transaction(['stockUpdates'], 'readwrite');
    const store = transaction.objectStore('stockUpdates');
    return store.add(update);
  }

  /**
   * Get pending operations count
   */
  getPendingCount() {
    return this.syncQueue.length;
  }

  /**
   * Check if online
   */
  checkOnline() {
    return navigator.onLine;
  }
}

// Initialize offline manager
let offlineManager;
if ('indexedDB' in window) {
  offlineManager = new OfflineManager();
  window.offlineManager = offlineManager;
} else {
  console.warn('[OfflineManager] IndexedDB not supported');
}
