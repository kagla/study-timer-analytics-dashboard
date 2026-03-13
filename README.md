# Study Timer Analytics Dashboard

학습 시간을 측정하고 분석하는 웹 애플리케이션입니다.
과목별로 공부 시간을 기록하고, 대시보드에서 학습 통계를 시각적으로 확인할 수 있습니다.

## 기술 스택

| 분류 | 기술 |
|------|------|
| Backend | Laravel 12.x (PHP 8.4) |
| Frontend | Blade + Tailwind CSS 4.x + Alpine.js 3.x |
| Charts | Chart.js 4.x (CDN) |
| Auth | Laravel Breeze (Blade stack) |
| Database | SQLite |

## 시스템 요구사항

- PHP >= 8.2
- Composer >= 2.x
- Node.js >= 18.x
- npm >= 9.x

## 설치 방법

### 1. 프로젝트 클론

```bash
git clone <repository-url> study-timer-analytics-dashboard
cd study-timer-analytics-dashboard
```

### 2. PHP 의존성 설치

```bash
composer install
```

### 3. 환경 설정

```bash
cp .env.example .env
php artisan key:generate
```

`.env` 파일에서 필요한 설정을 수정합니다:

```dotenv
APP_NAME="Study Timer"     # 브라우저 탭에 표시될 이름
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite       # 기본값, 변경 불필요
```

> SQLite가 기본 데이터베이스입니다. MySQL/PostgreSQL을 사용하려면 `.env`에서 `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE` 등을 수정하세요.

### 4. 데이터베이스 생성 및 마이그레이션

```bash
# SQLite 파일 생성 (이미 있으면 생략 가능)
touch database/database.sqlite

# 테이블 생성
php artisan migrate
```

생성되는 테이블:
- `users` — 사용자 (Breeze 기본)
- `subjects` — 과목 (이름, 색상)
- `study_sessions` — 학습 세션 (시작/종료 시간, 학습 시간)

### 5. 프론트엔드 빌드

```bash
npm install
npm run build
```

### 6. 개발 서버 실행

```bash
php artisan serve
```

브라우저에서 `http://localhost:8000` 에 접속합니다.

> **개발 모드**: Tailwind CSS 실시간 반영을 위해 별도 터미널에서 `npm run dev`를 함께 실행하세요.

---

## 사용 방법

### 회원가입 / 로그인

1. `http://localhost:8000/register` 에서 계정을 생성합니다.
2. 이름, 이메일, 비밀번호를 입력하고 가입합니다.
3. 로그인하면 대시보드로 이동합니다.

---

### Step 1: 과목 등록

학습 시간을 기록하려면 먼저 과목을 등록해야 합니다.

1. 상단 네비게이션에서 **Subjects** 클릭
2. **+ NEW SUBJECT** 버튼 클릭
3. 과목명 입력 (예: "수학", "영어", "프로그래밍")
4. 색상 선택 — 8가지 프리셋 중 선택하거나, 하단 커스텀 color picker로 원하는 색상 지정
5. **Save** 클릭

등록한 과목은 카드 형태로 표시되며, **Edit** / **Delete** 버튼으로 수정 및 삭제할 수 있습니다.

> 과목 삭제 시 해당 과목의 학습 기록도 함께 삭제됩니다. 삭제 전 경고 메시지가 표시됩니다.

---

### Step 2: 타이머로 학습 시간 기록

1. 상단 네비게이션에서 **Timer** 클릭
2. 설정 패널에서:
   - **Subject**: 학습할 과목 선택 (필수)
   - **Focus Duration**: 집중 시간 선택 (1분 / 15분 / 25분 / 45분 / 60분)
   - **Break Duration**: 휴식 시간 설정 (토글로 on/off 가능, 1분 / 3분 / 5분 / 10분 / 15분)
   - **Notification Sound**: 알림음 on/off 토글 (🔔 Test 버튼으로 미리 듣기 가능)
3. 가운데 **재생 버튼(▶)** 클릭으로 타이머 시작

#### 타이머 진행 중

- **원형 프로그레스 바**: 남은 시간에 따라 원이 줄어들며, 시간이 적어지면 색상이 변합니다
- **일시정지(⏸)**: 잠시 멈춤 → 재생 버튼으로 재개
- **중단(⏹)**: 타이머 즉시 종료
  - 1분 이상 진행: 세션이 DB에 저장됨
  - 1분 미만 진행: 세션이 폐기됨 (알림 표시)

#### 타이머 완료

- 알림음 재생 (3음 상승 멜로디 C6→E6→G6, 설정에서 on/off 가능)
- 브라우저 알림(Notification) 표시 (권한 허용 시)
- 토스트 메시지: "Focus session complete! Great job!"
- 휴식 시간이 설정된 경우 자동으로 휴식 타이머 시작
- 학습 세션이 자동으로 DB에 저장됩니다

---

### Step 3: 대시보드에서 통계 확인

상단 네비게이션에서 **Dashboard** 클릭

#### 통계 카드 (상단 3개)

| 카드 | 설명 |
|------|------|
| **Today** | 오늘 총 학습 시간 |
| **This Week** | 이번 주 (월~일) 총 학습 시간 |
| **This Month** | 이번 달 총 학습 시간 |

시간은 `Xh Ym` 형식으로 표시됩니다 (예: 2h 30m).

#### 일별 학습 시간 그래프 (막대 차트)

- 최근 7일간 일별 학습 시간
- X축: 날짜 (mm/dd + 요일)
- Y축: 학습 시간
- 오늘 날짜는 진한 인디고 색상으로 강조
- 막대에 마우스를 올리면 정확한 시간 표시

#### 과목별 학습 비율 (도넛 차트)

- 이번 주 기준 과목별 학습 시간 비율
- 각 과목에 설정한 색상으로 표시
- 하단 범례에 과목명 + 정확한 시간 표시

---

### Step 4: 학습 기록 조회

상단 네비게이션에서 **Study Log** 클릭

#### 필터

- **기간**: Today / This Week / This Month / All 버튼 클릭 (기본값: This Week)
- **과목**: 드롭다운에서 특정 과목 선택 (기본값: All Subjects)

#### 테이블 정보

| 컬럼 | 설명 |
|------|------|
| Subject | 과목명 (색상 라벨 포함) |
| Started | 시작 일시 (mm/dd HH:mm) |
| Ended | 종료 시간 (HH:mm) — 데스크톱에서만 표시 |
| Duration | 학습 시간 (Xh Ym 형식) |
| 삭제 | 휴지통 아이콘 클릭 → 확인 모달 → 삭제 |

- 상단에 필터 결과 기준 **총 세션 수**와 **총 학습 시간** 표시
- 페이지당 20개씩 표시, 하단 페이지네이션

---

## 주요 기능 요약

| 기능 | 경로 | 설명 |
|------|------|------|
| 대시보드 | `/dashboard` | 통계 카드 + 일별/과목별 그래프 |
| 타이머 | `/timer` | 카운트다운 타이머 + 자동 세션 저장 |
| 과목 관리 | `/subjects` | 과목 CRUD + 색상 설정 |
| 학습 기록 | `/study-sessions` | 필터 + 테이블 + 페이지네이션 |
| 프로필 | `/profile` | 이름/이메일 변경, 계정 삭제 |

## 프로젝트 구조

```
app/
├── Http/Controllers/
│   ├── DashboardController.php      # 대시보드 통계 쿼리
│   ├── TimerController.php          # 타이머 페이지 (과목 목록 전달)
│   ├── SubjectController.php        # 과목 CRUD (resource controller)
│   └── StudySessionController.php   # 학습 세션 API + 기록 목록/삭제
├── Models/
│   ├── User.php                     # hasMany: subjects, studySessions
│   ├── Subject.php                  # belongsTo: user / hasMany: studySessions
│   └── StudySession.php             # belongsTo: user, subject
├── Http/Requests/
│   ├── StoreSubjectRequest.php      # 과목 생성 유효성 검사
│   └── UpdateSubjectRequest.php     # 과목 수정 유효성 검사
└── Policies/
    └── SubjectPolicy.php            # 과목 소유권 검증

resources/views/
├── dashboard.blade.php              # 통계 카드 + Chart.js 그래프
├── timer/index.blade.php            # 타이머 UI + Alpine.js 로직
├── subjects/
│   ├── index.blade.php              # 과목 카드 목록
│   ├── create.blade.php             # 과목 생성 폼
│   ├── edit.blade.php               # 과목 수정 폼
│   └── _form.blade.php              # 공유 폼 partial (색상 팔레트)
├── study-sessions/
│   └── index.blade.php              # 학습 기록 테이블 (필터/페이지네이션)
└── layouts/
    ├── app.blade.php                # 기본 레이아웃 (Toast 알림 포함)
    └── navigation.blade.php         # 상단 네비게이션 바
```

## API 엔드포인트 (내부용)

타이머 페이지에서 AJAX로 호출하는 내부 API입니다.

| Method | URL | 설명 |
|--------|-----|------|
| `POST` | `/api/study-sessions` | 세션 시작 (subject_id, started_at) |
| `PATCH` | `/api/study-sessions/{id}` | 세션 종료 (ended_at → duration 자동 계산) |
| `DELETE` | `/api/study-sessions/{id}` | 세션 삭제 (1분 미만 중단 시) |

## 테스트

```bash
php artisan test
```

## License

[MIT license](https://opensource.org/licenses/MIT)
