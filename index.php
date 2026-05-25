<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sistema de Missão</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: linear-gradient(135deg, #d8b4fe, #f9a8d4);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
      color: white;
    }

    .container {
      width: 100%;
      max-width: 800px;
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 0 20px rgba(186, 85, 211, 0.35);
    }

    h1 {
      text-align: center;
      margin-bottom: 25px;
      color: #ffe4f7;
    }

    .form-group {
      margin-bottom: 18px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      color: #fff0fb;
    }

    input {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      border: none;
      outline: none;
      font-size: 16px;
      background: rgba(255,255,255,0.2);
      color: white;
    }

    input::placeholder {
      color: #fce7f3;
    }

    button {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 12px;
      background: linear-gradient(90deg, #f472b6, #c084fc);
      color: white;
      font-size: 17px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
      margin-top: 10px;
    }

    button:hover {
      background: linear-gradient(90deg, #ec4899, #a855f7);
    }

    .resultado {
      margin-top: 30px;
      background: rgba(255,255,255,0.08);
      border-radius: 15px;
      padding: 20px;
    }

    .resultado h2 {
      margin-bottom: 15px;
      color: #ffe4f7;
    }

    .alerta {
      margin-top: 15px;
      padding: 12px;
      border-radius: 10px;
      font-weight: bold;
    }

    .perigo {
      background: #f472b6;
      color: white;
    }

    .warning {
      background: #f9a8d4;
      color: #4a044e;
    }

    pre {
      margin-top: 15px;
      background: #4a044e;
      padding: 15px;
      border-radius: 10px;
      overflow-x: auto;
      color: #fbcfe8;
    }
  </style>
</head>
<body>

  <div class="container">
    <h1>Sistema de Missão</h1>

    <div class="form-group">
      <label for="rm">RM</label>
      <input type="number" id="rm" placeholder="Digite o RM" />
    </div>

    <button onclick="calcularMissao()">Calcular Recursos</button>

    <div class="resultado" id="resultado" style="display:none;">
      <h2>Resultado da Missão</h2>
      <div id="dados"></div>
      <div id="alertas"></div>
      <pre id="json"></pre>
    </div>
  </div>

  <script>
    function calcularMissao() {
      const rm = Number(document.getElementById('rm').value);

      const fase = {
        nome: 'Montanha',
        distancia: 42,
        altitude: 1800,
        dificuldade: 4
      };

      // Energia inicial
      let energia = Math.round(rm + 2);

      // Água inicial
      let agua = Math.round(energia * 0.15);

      // Combustível inicial
      let combustivel = Math.round((energia * 0.10) + (agua * 0.40));

      // Consumos
      const consumoEnergia = fase.distancia + (fase.dificuldade * 2);
      const consumoAgua = fase.distancia * 3;
      const consumoCombustivel = (fase.altitude + 100) * 2;

      // Recursos finais
      let energiaFinal = energia - consumoEnergia;
      let aguaFinal = agua - consumoAgua;
      let combustivelFinal = combustivel - consumoCombustivel;

      let pontuacao = 100;
      let alertas = '';

      // Penalidade energia
      if (energiaFinal < energia * 0.30) {
        pontuacao -= 20;
        alertas += '<div class="alerta perigo">⚠️ Energia abaixo de 30% - Penalidade de 20 pontos aplicada.</div>';
      }

      // Alerta água
      if (aguaFinal <= 10) {
        alertas += '<div class="alerta warning">💧 Alerta de desidratação.</div>';
      }

      // Falha combustível
      if (combustivelFinal < 0) {
        alertas += '<div class="alerta perigo">⛽ Combustível insuficiente - Missão falhou.</div>';
      }

      // JSON final
      const dadosJson = {
        rm: rm,
        recursos: {
          energia: energiaFinal,
          agua: aguaFinal,
          combustivel: combustivelFinal
        },
        fase: fase
      };

      // Mostrar dados
      document.getElementById('resultado').style.display = 'block';

      document.getElementById('dados').innerHTML = `
        <p><strong>Energia Inicial:</strong> ${energia}</p>
        <p><strong>Água Inicial:</strong> ${agua}</p>
        <p><strong>Combustível Inicial:</strong> ${combustivel}</p>
        <hr style="margin:15px 0;">
        <p><strong>Energia Final:</strong> ${energiaFinal}</p>
        <p><strong>Água Final:</strong> ${aguaFinal}</p>
        <p><strong>Combustível Final:</strong> ${combustivelFinal}</p>
        <p><strong>Pontuação:</strong> ${pontuacao}</p>
      `;

      document.getElementById('alertas').innerHTML = alertas;

      document.getElementById('json').textContent = JSON.stringify(dadosJson, null, 2);

      // Salvar no LocalStorage
      localStorage.setItem('dadosMissao', JSON.stringify(dadosJson));
    }
  </script>

</body>
</html>