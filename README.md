<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# ProjectManagement

一個以 Laravel 11 + Inertia.js + Vue 3 為基礎的專案管理系統，支援專案、任務、檔案管理，並整合 CI/CD 自動化部署。

---

## 目錄

- [專案簡介](#專案簡介)
- [安裝與設定](#安裝與設定)
- [測試](#測試)
- [前端建置](#前端建置)
- [CI/CD](#cicd)
- [部署](#部署)
- [環境變數](#環境變數)
- [授權](#授權)

---

## 專案簡介

- 基於 [Laravel 11.x](https://laravel.com/) 框架，結合 Inertia.js、Vue 3 SPA 架構。
- 支援專案、任務、檔案 CRUD 與巢狀資源管理。
- 前後端分離，Vite 打包、Bootstrap 5 樣式。
- 完整 Feature/Unit 測試，CI/CD 自動化。

---

## 安裝與設定

1. 下載專案：
    ```bash
    git clone https://github.com/Diego09182/ProjectManagement.git
    cd ProjectManagement
    ```
2. 安裝 PHP 依賴：
    ```bash
    composer install
    ```
3. 安裝 Node.js 依賴：
    ```bash
    npm install
    ```
4. 複製環境檔並產生金鑰：
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
5. 設定 `.env` 資料庫連線：
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=your_database
    DB_USERNAME=your_user
    DB_PASSWORD=your_password
    ```
6. 執行資料庫遷移：
    ```bash
    php artisan migrate
    ```
7. 啟動開發伺服器：
    ```bash
    php artisan serve
    ```

---

## 測試

- 執行所有測試：
    ```bash
    ./vendor/bin/phpunit
    ```
- 程式碼格式檢查：
    ```bash
    ./vendor/bin/pint
    ```

---

## 前端建置

- 建置生產資產：
    ```bash
    npm run build
    ```
- 開發模式監聽：
    ```bash
    npm run dev
    ```

---

## CI/CD

- 採用 GitHub Actions，推送至 `master` 會自動：
    - 安裝依賴、執行 Pint、PHPUnit、Vite build
    - 建立 release artifact
    - 產生自動部署流程（Linux 伺服器）
- 需設定 GitHub Secrets：
    - `DEPLOY_HOST`、`DEPLOY_USERNAME`、`DEPLOY_KEY`、`DEPLOY_PORT`、`DEPLOY_PATH`
- 伺服器需預先建立 shared/.env 與 shared/storage，並指向 `/current/public`

---

## 部署

- Linux 部署腳本於 `scripts/deploy.sh`，支援 release 切換、回滾、快照。
- 每次部署會產生新 release，保留五個版本，可隨時回滾。
- 上傳檔案與快取、session、view 皆存於 shared/storage，release 間共用。
- Windows/XAMPP 請參考 workflow 註解，自行調整 PowerShell/CD 流程。

---

## 環境變數

- `.env` 需設定資料庫、郵件、第三方服務金鑰等。
- 測試環境預設使用 SQLite。
- 重要機密請勿提交至版本庫。

---

## 授權

本專案採用 [MIT License](https://opensource.org/licenses/MIT)。
