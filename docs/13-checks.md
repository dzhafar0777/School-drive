# School Drive — санҷишҳои функсионалӣ ва техникӣ

## 1. Вазъи санҷиш

Ин ҳуҷҷат нақшаи санҷиш аст, на далели иҷро шудани тестҳо.

### Ихтилофи блоккунанда, ки дар репозиторий дида шуд

- `database/01-schema.sql` базаи `school_drive` ва нақшҳои `admin`, `teacher`, `student`-ро муайян мекунад.
- `config.php` ҳоло ба `driving_school` пайваст мешавад.
- `database.sql`, `admin.php`, `instructor.php`, `student.php` ва `login.php` қисман ё пурра мантиқи автошколаро истифода мебаранд.
- `login.php` майдони `password`-ро мехонад, дар ҳоле ки schema-и School Drive `password_hash` дорад.

Аз ин рӯ, тестҳои School Drive то ҳамоҳангсозии код ва база бояд `BLOCKED` бошанд, на `PASS`.

## 2. Пешшартҳо

- PHP 8.x бо PDO MySQL.
- MySQL 8.0+ мувофиқи `database/01-schema.sql`.
- Web server бо document root-и дуруст.
- InnoDB ва `utf8mb4`.
- Нусхаи эҳтиётӣ пеш аз migration.
- Ҳисобҳои тестӣ барои `admin`, `teacher`, `student`.
- Файлҳои безарари PDF/DOCX/TXT ва як файли бо extension-и манъшуда.
- Санҷиш аввал дар staging ё test database, на production.

## 3. Санҷиши синтаксиси PHP

```bash
find . -path './vendor' -prune -o -name '*.php' -print0 | xargs -0 -n1 php -l
```

Агар smoke test илова шавад:

```bash
php tests/smoke.php
```

`php -l` танҳо синтаксисро месанҷад; пайвасти DB, business rules ё security-ро тасдиқ намекунад.

## 4. Санҷиши schema

Пас аз ворид кардани `database/01-schema.sql` дар базаи холии тестӣ:

```sql
SHOW TABLES;
SHOW CREATE TABLE users;
SHOW CREATE TABLE materials;
SHOW CREATE TABLE submissions;
```

Ҷадвалҳои интизоршаванда: `users`, `students`, `teachers`, `subjects`, `categories`, `materials`, `material_files`, `assignments`, `submissions`.

Санҷиши foreign key:

```sql
SELECT t.*
FROM teachers t
LEFT JOIN users u ON u.id = t.user_id
WHERE u.id IS NULL;

SELECT m.*
FROM materials m
LEFT JOIN teachers t ON t.id = m.teacher_id
LEFT JOIN subjects s ON s.id = m.subject_id
WHERE t.id IS NULL OR s.id IS NULL;
```

Ҳар ду query бояд 0 сатр баргардонанд.

## 5. Санҷишҳои аутентификатсия ва сессия

| ID | Санҷиш | Натиҷаи интизоршаванда |
|---|---|---|
| SD-CHK-01 | Login бо маълумоти дуруст | Сессияи нав; равонакунӣ мувофиқи нақш |
| SD-CHK-02 | Пароли нодуруст | Рад бо паёми умумӣ |
| SD-CHK-03 | Session ID пас аз login | `session_regenerate_id(true)` ё муодили он |
| SD-CHK-04 | Logout | Сессия ва cookie бекор |
| SD-CHK-05 | Дастрасӣ ба панели хусусӣ бе login | Рад ё redirect ба login |
| SD-CHK-06 | Парол дар DB | Танҳо `password_hash`, на plain text |
| SD-CHK-07 | Нақши ношинос | Дастрасӣ рад |
| SD-CHK-08 | Бақайдгирии оммавӣ бо role=admin | Рад карда шавад |

## 6. Санҷишҳои нақш ва ownership

| ID | Санҷиш | Натиҷаи интизоршаванда |
|---|---|---|
| SD-CHK-09 | STUDENT ба панели ADMIN | `403` ё redirect; маълумоти admin пинҳон |
| SD-CHK-10 | STUDENT ба амалиёти TEACHER | Рад |
| SD-CHK-11 | TEACHER ба амалиёти ADMIN | Рад |
| SD-CHK-12 | TEACHER маводи омӯзгори дигарро тағйир медиҳад | `404/403`; маълумот бетағйир |
| SD-CHK-13 | STUDENT submission-и дигар хонандаро мекушояд | `404/403` |
| SD-CHK-14 | ADMIN ба панели идоракунӣ | Иҷозат; амалиёт audit мешавад |
| SD-CHK-15 | Ҳисоби ғайрифаъол ворид мешавад | Login ё амалҳои хусусӣ рад |

Санҷиши ҳуқуқ бояд дар сервер иҷро шавад; танҳо пинҳон кардани тугма дар интерфейс кофӣ нест.

## 7. Санҷишҳои мавод

| ID | Санҷиш | Натиҷаи интизоршаванда |
|---|---|---|
| SD-CHK-16 | Омӯзгор мавод месозад | `teacher_id` аз сессияи ҷорӣ гирифта шавад |
| SD-CHK-17 | title холӣ | Validation error; INSERT иҷро нашавад |
| SD-CHK-18 | subject_id нодуруст | `422`; SQL error фош нашавад |
| SD-CHK-19 | Ҷустуҷӯи кириллӣ | UTF-8 дуруст кор кунад |
| SD-CHK-20 | Филтр аз рӯи фан/категория | Танҳо натиҷаҳои мувофиқ |
| SD-CHK-21 | Омӯзгор маводи шахси дигарро таҳрир мекунад | Рад |
| SD-CHK-22 | Ҳазфи маводи дорои таърихи супориш | Таърихи зарурӣ беасос нест нашавад |

## 8. Санҷишҳои upload ва download

| ID | Санҷиш | Натиҷаи интизоршаванда |
|---|---|---|
| SD-CHK-23 | Upload PDF-и иҷозатдодашуда | Сабт ва пайваст ба мавод |
| SD-CHK-24 | Extension-и манъшуда | Рад |
| SD-CHK-25 | MIME қалбакӣ | Рад; ба номи файл танҳо бовар накунед |
| SD-CHK-26 | Андозаи аз лимит калон | `413` ё паёми мувофиқ |
| SD-CHK-27 | Номи файл бо `../` | Path traversal имкон надорад |
| SD-CHK-28 | URL-и файл барои корбари беиҷозат | Файл дастрас нест |
| SD-CHK-29 | Upload-и `.php` ё script | Рад ё нигоҳдорӣ ҳамчун data, ҳаргиз иҷро нашавад |
| SD-CHK-30 | Download барои корбари иҷозатдор | Файл бо header-и мувофиқ фиристода шавад |

Файлро берун аз web root нигоҳ доред ё download-ро тавассути handler-и санҷандаи иҷозат иҷро кунед.

## 9. Санҷишҳои супориш ва submission

| ID | Санҷиш | Натиҷаи интизоршаванда |
|---|---|---|
| SD-CHK-31 | Омӯзгор супориш месозад | teacher аз session гирифта шавад |
| SD-CHK-32 | Deadline дар гузашта | Мувофиқи қоидаи система рад/нишон дода шавад |
| SD-CHK-33 | Хонанда супориши иҷозатдорро мекушояд | Матн ва deadline дуруст |
| SD-CHK-34 | Хонанда кори худро мефиристад | Сабти submission барои student-и ҷорӣ |
| SD-CHK-35 | Хонанда барои супориши беиҷозат мефиристад | Рад |
| SD-CHK-36 | Submission-и такрорӣ | Constraint ва сиёсати такрор дуруст иҷро шавад |
| SD-CHK-37 | Омӯзгор кори хонандаро месанҷад | Танҳо кори супориши худаш |
| SD-CHK-38 | Омӯзгор кори омӯзгори дигарро тағйир медиҳад | Рад |
| SD-CHK-39 | Супоридан баъд аз deadline | Қоида дар backend ва UI яксон бошад |

## 10. Санҷишҳои амният

| ID | Санҷиш | Натиҷаи интизоршаванда |
|---|---|---|
| SD-CHK-40 | SQL injection дар login/search | PDO prepared statements |
| SD-CHK-41 | XSS дар title/description | Output escaping бо `htmlspecialchars` ё `textContent` |
| SD-CHK-42 | POST бе CSRF token | Рад; DB тағйир наёбад |
| SD-CHK-43 | Session fixation | Session ID пас аз login нав |
| SD-CHK-44 | Cookie settings | `HttpOnly`, `SameSite`; `Secure` дар HTTPS |
| SD-CHK-45 | Хатои DB | Credentials, SQL ва stack trace фош нашавад |
| SD-CHK-46 | IDOR — ID-и объекти дигар | Ownership ва role дар сервер санҷида шаванд |
| SD-CHK-47 | Brute-force login | Rate limit/backoff |
| SD-CHK-48 | Маводи private барои guest | Metadata ва файли хусусӣ фош нашавад |

## 11. HTTP smoke checks

Танҳо пас аз татбиқи router-и `/api/v1`:

```bash
curl -i https://YOUR-DOMAIN/api/v1/health
curl -i https://YOUR-DOMAIN/api/v1/materials
curl -i https://YOUR-DOMAIN/api/v1/subjects
curl -i https://YOUR-DOMAIN/api/v1/materials/1
curl -i -X DELETE https://YOUR-DOMAIN/api/v1/health
curl -i https://YOUR-DOMAIN/api/v1/route-that-does-not-exist
```

Интизории тарҳрезӣ: `200` барои route-и дуруст, `405` барои method-и нодуруст ва `404` барои route-и номаълум. Пеш аз татбиқ ин endpoint-ҳоро фаъол ҳисоб накунед.

## 12. Release checklist

- [ ] `config.php` ба `school_drive` пайваст шудааст.
- [ ] `database.sql`-и автошкола аз насби School Drive хориҷ/архив шудааст.
- [ ] Login бо `password_hash` кор мекунад.
- [ ] Нақшҳо танҳо `admin`, `teacher`, `student` мебошанд.
- [ ] Логикаи `instructor.php` ба `teacher.php` танҳо баъди мутобиқсозӣ кӯчонида шудааст.
- [ ] Ҳамаи саҳифаҳои хусусӣ role ва ownership guard доранд.
- [ ] CSRF барои амалиётҳои тағйирдиҳанда фаъол аст.
- [ ] Upload ва private download санҷида шудаанд.
- [ ] Backup ва restore дар staging санҷида шудаанд.
- [ ] Тестҳои блоккунанда PASS шудаанд.
- [ ] Паролҳои demo дар production нестанд.
- [ ] Ин ҳуҷҷат бо implementation-и воқеӣ ҳамоҳанг шудааст.

## 13. Сабти натиҷа

- `PASS` — тест воқеан иҷро шуд ва натиҷаи интизоршаванда гирифт.
- `FAIL` — натиҷа нодуруст; issue ва далел сабт шавад.
- `BLOCKED` — пешшарт ё татбиқи зарурӣ нест.
- `NOT RUN` — иҷро нашудааст.

Барои ҳар иҷро сана, commit SHA, муҳит, версияи PHP/MySQL, ID, натиҷа ва далелро сабт кунед. Тестро бе иҷрои воқеӣ PASS қайд накунед.
