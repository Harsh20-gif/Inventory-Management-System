# Premium Inventory Management System (IMS)

A professional-grade, high-density inventory management system built with Laravel 11 and Vanilla CSS/JS.

## 🚀 How to Run

1.  **Clone the repository**:
    ```bash
    git clone [repository-url]
    cd inventory-management-main
    ```

2.  **Install dependencies**:
    ```bash
    composer install
    ```

3.  **Setup environment**:
    ```bash
    copy .env.example .env
    php artisan key:generate
    ```

4.  **Run the application**:
    ```bash
    php artisan serve
    ```

## 👥 Roles & Access

The system is divided into two primary operational zones:

### 1. Admin Zone
Designed for management and system-wide control.
*   **Access Link**: [http://localhost:8000/admin/dashboard](http://localhost:8000/admin/dashboard)
*   **Key Modules**: User Management, Product Catalog, Inventory Control, Sales & Invoicing, Production Management, and Detailed Reports.

### 2. Warehouse Staff Zone
A dedicated portal for physical floor operations.
*   **Access Link**: [http://localhost:8000/warehouse/dashboard](http://localhost:8000/warehouse/dashboard)
*   **Key Modules**: Receiving Goods, Put Away (Stock In), Pick/Pack/Ship (Stock Out), Stock Transfer, and Cycle Counting.

---

## 🔗 Quick Access
*   **Login Page**: [http://localhost:8000/](http://localhost:8000/)
*   **Admin Dashboard**: [http://localhost:8000/admin/dashboard](http://localhost:8000/admin/dashboard)
*   **Warehouse Dashboard**: [http://localhost:8000/warehouse/dashboard](http://localhost:8000/warehouse/dashboard)
