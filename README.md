# Requests

## Получить все заказы
`GET /api/v1/orders`
```
params: { status: [shipped, pending, ...], tags: [tag1, tag2, ...] }
```
#### Example
```
/api/v1/orders?status=shipped&tags[0]=Vip
```
#### Response 200
```json
[
    {
        "order_number": "LSQEDNCLNS",
        "status": "shipped",
        "total_amount": "1200.50",
        "tags": [
            {
                "name": "Vip",
                "slug": "vip",
                "added_at": "2025-12-10 12:48:53"
            },
            {
                "name": "Urgent",
                "slug": "urgent",
                "added_at": "2025-12-10 12:48:53"
            }
        ],
        "items": [
            {
                "id": 9,
                "product_name": "test product 1",
                "quantity": 1,
                "price": "1200.50"
            }
        ]
    }
]
```
---
## Получить заказ по номеру
`GET /api/v1/orders/{order_number}`
#### Example
```
/api/v1/orders/8OZ0TL6IV3
```
#### Response 200
```json
{
    "order_number": "8OZ0TL6IV3",
    "status": "pending",
    "total_amount": "2401.00",
    "tags": [
        {
            "name": "Vip",
            "slug": "vip",
            "added_at": "2025-12-10 13:04:25"
        },
        {
            "name": "Urgent",
            "slug": "urgent",
            "added_at": "2025-12-10 13:04:25"
        }
    ],
    "items": [
        {
            "id": 17,
            "product_name": "test product 1",
            "quantity": 1,
            "price": "1200.50"
        },
        {
            "id": 18,
            "product_name": "test product 2",
            "quantity": 1,
            "price": "1200.50"
        }
    ]
}
```
---
## Создать заказ
`POST /api/v1/orders`
#### Example
```
/api/v1/orders
```
#### Request
```json
{
    "items": [
        {
            "product_name": "test product 1",
            "quantity": 1,
            "price": 1200.50
        },
        {
            "product_name": "test product 2",
            "quantity": 1,
            "price": 1200.50
        }
    ],
    "tags": ["Vip", "Urgent"]
}
```
#### Response 201
```json
{
    "order_number": "S8DYBM8TKT",
    "status": "pending",
    "total_amount": 2401,
    "tags": [
        {
            "name": "Vip",
            "slug": "vip",
            "added_at": "2025-12-10 13:45:34"
        },
        {
            "name": "Urgent",
            "slug": "urgent",
            "added_at": "2025-12-10 13:45:34"
        }
    ],
    "items": [
        {
            "id": 20,
            "product_name": "test product 1",
            "quantity": 1,
            "price": "1200.50"
        },
        {
            "id": 21,
            "product_name": "test product 2",
            "quantity": 1,
            "price": "1200.50"
        }
    ]
}
```
---
## Обновить заказ по номеру заказа
`PATCH /api/v1/orders/{order_number}`
#### Example
```
/api/v1/orders/8OZ0TL6IV3
```
#### Request
```json
{
    "tags": ["Vip"],
    "status": "canceled"
}
```
#### Response 200
```json
{
    "order_number": "8OZ0TL6IV3",
    "status": "canceled",
    "total_amount": "2401.00",
    "tags": [
        {
            "name": "Vip",
            "slug": "vip",
            "added_at": "2025-12-10 13:04:25"
        }
    ],
    "items": [
        {
            "id": 19,
            "product_name": "test product 1",
            "quantity": 1,
            "price": "1200.50"
        }
    ]
}
```
---
### Важно!!!
В этом тестовом задании я не использовал авторизацию и привязку к юзеру, не использовал bearer

Не использовал DTO и Invokable, в большом проекте я бы их использовал

Не использовал MailPit для почты и реальные инструменты для Mail/SMS/Log нотификаций

Не использовал подписки на заказ от юзеров с отслеживанием изменений статуса

### Итог
Я использовал минимальный набор для работы с моделями и контроллерами, конечно тут можно написать многое (хелмперы для ответом сервера, коды ошибок и тд),
на реальном проекте это все бы учитывалось и прописывалось
