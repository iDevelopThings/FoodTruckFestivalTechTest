# Setup

Even though we shouldn't... I published the .env file so you can get quick setup. I used sqlite for the database also.

```shell
git clone https://github.com/idevelopthings/FoodTruckFestivalTechTest.git
cd FoodTruckFestivalTechTest

composer install
php artisan migrate
```

# Data ingestion:

There is example data in .tech_test folder.
To use custom data, modify .tech_test/trucks.csv and .tech_test/menu_items.csv

```shell
php artisan import:data
```

# API

If you use jetbrains ides, there's also a http client file at `.tech_test/api.rest` to quickly try out the endpoints.

## List all trucks

**GET** `/api/trucks`

Content-Type: application/json

| Field      | Type        | Required | Desc                                                                |
|------------|-------------|----------|---------------------------------------------------------------------|
| vegetarian | bool/string | no       | Filters list to contain trucks that do/dont have vegetarian options |
| food_type  | string      | no       | Filters list to contain trucks that do/dont have vegetarian options |
| order      | string      | no       | Order by `dietary_score` or `avg_rating`                            |

**Request:**

**GET** `/api/trucks?vegetarian=yes&food_type=Mexican`

**Response:**

```json
{
  "data": [
    {
      "id": 5,
      "name": "Green Garden",
      "food_type": "Vegan",
      "description": "Healthy plant-based bowls and wraps",
      "prep_time": 8,
      "avg_rating": 0,
      "dietary_score": 100,
      "created_at": "2025-09-15T15:11:04.000000Z",
      "updated_at": "2025-09-15T15:14:00.000000Z"
    }
  ],
  "links": {
    "first": "http:\/\/foodtruckfestivaltechtest.test\/api\/trucks?page=1",
    "last": "http:\/\/foodtruckfestivaltechtest.test\/api\/trucks?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "links": [
      {
        "url": null,
        "label": "&laquo; Previous",
        "page": null,
        "active": false
      },
      {
        "url": "http:\/\/foodtruckfestivaltechtest.test\/api\/trucks?page=1",
        "label": "1",
        "page": 1,
        "active": true
      },
      {
        "url": null,
        "label": "Next &raquo;",
        "page": null,
        "active": false
      }
    ],
    "path": "http:\/\/foodtruckfestivaltechtest.test\/api\/trucks",
    "per_page": 15,
    "to": 5,
    "total": 5
  }
}
```

## Menu for a truck

**GET** `/api/trucks/{truck_id}/menu`

Content-Type: application/json

**Request:**

**GET** `/api/trucks/1/menu`

**Response:**

```json
{
  "data": [
    {
      "id": 1,
      "name": "Carne Asada Taco",
      "price": 350,
      "discount": 70,
      "category": "main",
      "is_vegetarian": false,
      "is_available": true,
      "created_at": "2025-09-15T15:11:04.000000Z",
      "updated_at": "2025-09-15T15:14:00.000000Z",
      "food_truck_id": 1
    },
    {
      "id": 2,
      "name": "Vegetarian Quesadilla",
      "price": 500,
      "discount": 0,
      "category": "main",
      "is_vegetarian": true,
      "is_available": true,
      "created_at": "2025-09-15T15:11:04.000000Z",
      "updated_at": "2025-09-15T15:14:00.000000Z",
      "food_truck_id": 1
    },
    {
      "id": 3,
      "name": "Churros",
      "price": 250,
      "discount": 0,
      "category": "dessert",
      "is_vegetarian": true,
      "is_available": true,
      "created_at": "2025-09-15T15:11:04.000000Z",
      "updated_at": "2025-09-15T15:11:57.000000Z",
      "food_truck_id": 1
    }
  ]
}
```

## Add a truck rating, with comment

**POST** `/api/trucks/{truck_id}/rate`

Content-Type: application/json

| Field   | Type   | Required | Desc                                   |
|---------|--------|----------|----------------------------------------|
| rating  | int    | yes      | Rating between 1-5 to give the truck   |
| comment | string | no       | Optional comment to go with the rating |

**Request:**

**POST** `/api/trucks/1/rate`

```json
{
  "rating": 4,
  "comment": "Great food."
}
```

**Response:**

```json
{
  "message": "Thank you for your rating!"
}
```

## Top 3 rated trucks

**GET** `/api/trucks/popular`

Content-Type: application/json

**Response:**

```json
{
  "data": [
    {
      "id": 1,
      "name": "Taco Fiesta",
      "food_type": "Mexican",
      "description": "Authentic street tacos with fresh ingredients",
      "prep_time": 7,
      "avg_rating": 4,
      "dietary_score": 83.333333333333,
      "created_at": "2025-09-15T15:11:04.000000Z",
      "updated_at": "2025-09-15T15:42:07.000000Z",
      "ratings_sum_rating": 16
    }
  ]
}
```

## Truck/Item search

**GET** `/api/search?query=...`

Content-Type: application/json

| Field | Type   | Required | Desc         |
|-------|--------|----------|--------------|
| query | string | yes      | Search query |

**Request:**

**GET** `/api/search?query=bbq`

**Response:**

```json
{
  "trucks": [
    {
      "id": 3,
      "name": "Smokey Joe's BBQ",
      "food_type": "BBQ",
      "description": "Slow-smoked meats with homemade sauces",
      "prep_time": 15,
      "avg_rating": 0,
      "dietary_score": 50,
      "created_at": "2025-09-15T15:11:04.000000Z",
      "updated_at": "2025-09-15T15:13:31.000000Z"
    }
  ],
  "items": [
    {
      "id": 8,
      "name": "BBQ Ribs",
      "price": 1200,
      "discount": 0,
      "category": "main",
      "is_vegetarian": false,
      "is_available": true,
      "created_at": "2025-09-15T15:11:04.000000Z",
      "updated_at": "2025-09-15T15:13:31.000000Z",
      "food_truck_id": 3
    }
  ]
}
```

## Recommended items

**GET** `/api/recommend/{item_id}`

**Request:**

**GET** `/api/recommend/1`

**Response:**

```json
{
  "data": [
    {
      "id": 7,
      "name": "Pulled Pork Sandwich",
      "price": 750,
      "discount": 150,
      "category": "main",
      "is_vegetarian": false,
      "is_available": true,
      "created_at": "2025-09-15T15:11:04.000000Z",
      "updated_at": "2025-09-15T15:14:00.000000Z",
      "food_truck_id": 3
    },
    {
      "id": 11,
      "name": "Spaghetti Carbonara",
      "price": 1000,
      "discount": 200,
      "category": "main",
      "is_vegetarian": false,
      "is_available": true,
      "created_at": "2025-09-15T15:11:04.000000Z",
      "updated_at": "2025-09-15T15:14:00.000000Z",
      "food_truck_id": 4
    }
  ]
}
```

## Stats

**GET** `/api/stats`

**Response:**

```json
{
  "avg_price": 657.6923076923077,
  "most_expensive_truck": {
    "id": 1,
    "name": "Taco Fiesta",
    "food_type": "Mexican",
    "description": "Authentic street tacos with fresh ingredients",
    "prep_time": 7,
    "avg_rating": 4,
    "dietary_score": 83.333333333333,
    "created_at": "2025-09-15T15:11:04.000000Z",
    "updated_at": "2025-09-15T15:42:07.000000Z"
  },
  "pct_vegan_items": 0.5384615384615384
}
```

## Assumptions:
- I store all prices in cents, rather than float/double
- We don't need any kind of api authentication with JWT or equivalent
- We wouldn't expose sensitive data for a truck, like the truck owners email/name
- In a typical app we'd probably use some morph/many-to-many relation for ratings(but felt unnecessary for this test)
- Avg truck rating caching:
    - I assumed we didn't want to use redis style caching, where we pull or fetch the result. This would result in
      unnecessary queries, potentially causing N+1 issues.
    - So instead, we'll observe new rating creations, and then cache on the truck
    - Typically depending on the amount of traffic we'd be expecting, if it's high, we'd also offload that potentially
      to a queued job, especially if we have millions of db entries, queue would also help with race conditions.
- Search endpoint:
    - That we want to search Trucks AND Menu Items together, and return both
    - I pondered for a little about whether this would be "search for a truck, and if nothing is found, search for an
      item instead" type search.
    - I was also tempted to use https://github.com/spatie/laravel-searchable package... but figured I'd just stick with
      what laravel gives me out of the box.

## Clarifying points:

For the most part, I just tried to keep things simple and sweet, the problem we're solving isn't overcomplicated, the
queries are quite basic, and for me the most important part of that, is just being able to easily add on to what we have
here(if this was a client/work project)

The whole thing took me roughly 4 hours.

## What I would improve?

- A lot of queries I used for data updates could have been replaced with bulk inserts/updates, but since they're kind of
  one-off/one-shot logic it's questionable if it's worth it.
- Replace search with laravel scout & Meilisearch/Elasticsearch