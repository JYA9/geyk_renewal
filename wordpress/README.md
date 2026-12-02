# GEYK Renewal WordPress 테마

테마 소스는 `geyk-renewal/`에 있습니다. WordPress 6.3 이상과 PHP 7.4 이상을 대상으로 하며 로컬 검증은 PHP 8.3에서 수행했습니다. 설치 ZIP에는 테마만 포함합니다.

## 화면과 콘텐츠

- 현재 WordPress 홈 주소에 새 한국어 홈을 표시합니다. 기존 홈 페이지의 ID, 본문, 공개 상태, 읽기 설정은 그대로 저장됩니다. 영어 홈은 `/?geyk_view=index.en`입니다.
- 새 소개·언론 보도·활동 상세는 홈 주소의 `geyk_view`로 선택합니다. 예를 들어 영어 소개는 `/?geyk_view=about.en`, 한국어 COP24 상세는 `/?geyk_view=detail&activity=cop24`입니다. 전체 페이지 캐시를 사용할 경우 홈에서 이 매개변수와 `activity`, `recruit`이 포함된 요청을 구분해야 합니다.
- 기존 `/about-2/`, `/history/`, 날짜 기반 글 주소, 카테고리 및 태그는 WordPress 기본 질의와 템플릿으로 처리합니다. 테마 활성화는 DB 콘텐츠, 영구주소 설정, 리디렉션, 메뉴 또는 다국어 플러그인 설정을 갱신하지 않습니다. 기존 본문 렌더링에 필요한 블록·단축코드 플러그인은 유지해야 합니다.
- 신규 화면 문구와 레이아웃은 `views/`, 활동·모집 데이터는 `public/records.js`, 언론 보도는 `public/press.js`, 한·영 본문 스냅샷은 `public/originals/`에서 관리합니다. 신규 화면은 이 스냅샷을 표시하며 기존 글과 자동 동기화되지 않습니다. 이후 CMS 연동 시 기존 글 ID를 기준으로 상세 본문과 목록을 연결할 수 있습니다. 현재도 기존 글·페이지 본문은 WordPress 편집기에서 수정할 수 있습니다.

- 사이트 아이콘이 따로 설정되어 있지 않으면 테마에 포함된 GEYK 심벌을 브라우저 탭에 표시합니다. WordPress에서 사이트 아이콘을 지정한 경우에는 해당 설정을 우선합니다.

## 분석 도구

- 운영 도메인 `geyk.org` 또는 `www.geyk.org`의 production 환경에서 테마 태그가 동작합니다.
- Clarity는 신규 홈·언론 보도에 리뉴얼 프로젝트를 사용합니다. 이 화면에서만 기존 Clarity 플러그인의 태그를 대체하며 기존 콘텐츠에는 플러그인의 프로젝트를 유지합니다.
- Amplitude는 한국어·영어 홈에서 기존 프로젝트와 `Press List Expanded` 이벤트를 유지합니다. 기존 WPCode 헤더에 동일 프로젝트 초기화가 있으면 그 설정을 사용합니다. 자체 로더는 WPCode 헤더가 없는 경우에 사용하며 기존 리뉴얼 초기화와 세션 리플레이 설정을 포함합니다. 별도 태그나 플러그인에서 관리하는 환경은 실제 활성화 전 중복 여부와 세션 리플레이 설정을 확인해야 합니다.
- `geyk_clarity_project_id`, `geyk_amplitude_project_key` 필터로 테마 태그를 변경하거나 빈 문자열로 끌 수 있습니다. 운영 백업을 실데이터 검증용으로 복원할 때에는 기존 WPCode 스니펫 등 플러그인 측 수집도 별도로 중지해야 합니다.

## 로컬 미리보기와 검증

WordPress Playground의 격리 인스턴스에서 테마를 활성화했습니다. 백업의 홈 설정 유형과 날짜 기반 영구주소 형식을 사용한 테스트 데이터로, 기존 페이지·글·분류·태그를 확인했습니다. 영어 모바일과 한국어 데스크톱에서 홈, 활동 필터, 언론 보도 더보기, 공고·활동 원문, 상세 언어 전환을 점검했습니다. 운영 백업 전체 복원, 운영 플러그인 조합, 분석 서버 실수집은 이번 검증에 포함하지 않았습니다.

미리보기 재실행 명령은 이 폴더에서 실행합니다.

```sh
npx --yes @wp-playground/cli@3.1.67 server --port 9400 \
  --mount "$PWD/geyk-renewal:/wordpress/wp-content/themes/geyk-renewal" \
  --blueprint "$PWD/preview-blueprint.json" --define WP_ENVIRONMENT_TYPE local
```
