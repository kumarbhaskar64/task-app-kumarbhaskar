
## About Task CRUD App

A Task Management Application with both REST API (Laravel) and a simple Vue.js frontend. experience to be truly fulfilling. The project demonstrates backend API development, frontend integration, validation, testing, and clean architecture practices.

## Project Setup Instructions

### 1 Clone the repository

 https://github.com/kumarbhaskar64/task-app-kumarbhaskar.git
 cd task-app-kumarbhaskar

### 2 Backend setup (Laravel)
Install backend dependency
 composer install

Create environment file:
 cp .env.example .env

Generate Application key
  php artisan key:generate

### 3 Database Migrations & Seeders
Run migration
 php artisan migrate

Run seeders
 php artisan db:seed

### 4 Run Test
Run Task API tests
 php artisan test tests/Feature/TaskApiTest.php

### 5 Frontend Setup (Vue n Vite)
Install Node dependencies:
 npm install

Run Vite dev server:
 npm run dev


## API Endpoints Documentation

Base URL (local): http://localhost/task-app-kumarbhaskar/public/api

### 1 Get All Task : /tasks 
	(GET) : http://localhost/task-app-kumarbhaskar/public/api/tasks?per_page=2
	Response :
	{
	    "data": [
	        {
	            "id": 7,
	            "title": "Eveniet quod voluptate ut voluptas.",
	            "description": "Sed enim fugiat autem provident enim dolores. Rem cum perspiciatis sed qui qui accusamus quia. Dolorem tempora quia fugiat sint sed.",
	            "status": "pending",
	            "due_date": null,
	            "created_at": "2026-01-28T03:26:37.000000Z",
	            "updated_at": "2026-01-28T03:26:52.000000Z",
	            "deleted_at": "2026-01-28T03:26:52.000000Z"
	        },
	        {
	            "id": 8,
	            "title": "Praesentium et laborum occaecati.",
	            "description": "Odio culpa repellendus occaecati architecto. Error vel enim quia et reiciendis. Rem beatae cumque ipsa iusto quis aspernatur. Provident sint nesciunt cum molestiae.",
	            "status": "completed",
	            "due_date": null,
	            "created_at": "2026-01-28T03:26:37.000000Z",
	            "updated_at": "2026-01-28T03:26:37.000000Z",
	            "deleted_at": "2026-01-28T03:26:37.000000Z"
	        }
	    ],
	    "meta": {
	        "current_page": 1,
	        "last_page": 4,
	        "per_page": 2,
	        "total": 8
	    }
	}

### 2 Create new Task (POST): /tasks 

 http://localhost/task-app-kumarbhaskar/public/api/tasks/7

 Request Data: 
 	{title: "My Task", status: "pending"}

 Response Data :
	 {
	    "data": {
	        "id": 16,
	        "title": "My Task",
	        "description": null,
	        "status": "pending",
	        "due_date": null,
	        "created_at": "2026-01-28T04:19:30.000000Z",
	        "updated_at": "2026-01-28T04:19:30.000000Z",
	        "deleted_at": "2026-01-28T04:19:30.000000Z"
	    }
	}

### 3 Get single task : /tasks/{id} 
 (GET) : http://localhost/task-app-kumarbhaskar/public/api/tasks/7
 Response Data :
 {
    "data": {
        "id": 7,
        "title": "Eveniet quod voluptate ut voluptas.",
        "description": "Sed enim fugiat autem provident enim dolores. Rem cum perspiciatis sed qui qui accusamus quia. Dolorem tempora quia fugiat sint sed.",
        "status": "pending",
        "due_date": null,
        "created_at": "2026-01-28T03:26:37.000000Z",
        "updated_at": "2026-01-28T03:26:52.000000Z",
        "deleted_at": "2026-01-28T03:26:52.000000Z"
    }
}


### 4 Update task (PUT): /tasks/{id} 
	Request Data :
	{status: "completed"}

	Response Data :
	 {
	    "data": {
	        "id": 16,
	        "title": "My Task",
	        "description": null,
	        "status": "completed",
	        "due_date": null,
	        "created_at": "2026-01-28T04:19:30.000000Z",
	        "updated_at": "2026-01-28T04:21:12.000000Z",
	        "deleted_at": "2026-01-28T04:21:12.000000Z"
	    }
	}

### 5 Delete task :  /tasks/{id} 
 (DELETE) : http://localhost/task-app-kumarbhaskar/public/api/tasks/8
 Response :
 204 No Content





