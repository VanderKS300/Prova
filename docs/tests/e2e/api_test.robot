*** Settings ***
Library    RequestsLibrary

*** Variables ***
${BASE_URL}    http://localhost:8000
${LOGIN_ENDPOINT}    ${BASE_URL}/../controllers/login_process.php
${DASHBOARD_URL}     ${BASE_URL}/dashboard.php
${EMAIL}    admin@recicla.com
${SENHA}    admin123

*** Test Cases ***
Login com credenciais válidas (simulado)
    Create Session    login_session    ${BASE_URL}
    ${resp}=    POST On Session    login_session    /../controllers/login_process.php
    ...    data=email=${EMAIL}&senha=${SENHA}
    Status Should Be    302    ${resp}
    Log    Login realizado (redirecionado para painel)

Listar Agendamentos (acesso protegido)
    Create Session    admin_session    ${BASE_URL}    cookies=${resp.cookies}
    ${resp2}=    GET On Session    admin_session    /dashboard.php
    Status Should Be    200    ${resp2}
    Should Contain    ${resp2.text}    Painel de Agendamentos
