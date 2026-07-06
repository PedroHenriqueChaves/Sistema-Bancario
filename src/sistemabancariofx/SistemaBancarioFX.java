/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/javafx/FXMain.java to edit this template
 */
package sistemabancariofx;



import javafx.application.Application;
import javafx.collections.*;
import javafx.geometry.*;
import javafx.scene.*;
import javafx.scene.control.*;
import javafx.scene.control.cell.PropertyValueFactory;
import javafx.scene.layout.*;
import javafx.scene.paint.*;
import javafx.scene.text.*;
import javafx.stage.*;
import javafx.beans.property.*;


import java.util.ArrayList;
import java.util.List;


interface Tributavel {
   
    double calcularTributo();
}


abstract class Conta implements Tributavel {

    
    private String numero;
    private String titular;
    private double saldo;

    
    public Conta(String numero, String titular, double saldoInicial) {
        this.numero  = numero;
        this.titular = titular;
        this.saldo   = saldoInicial;
    }

    
    public String getNumero()  { return numero; }
    public String getTitular() { return titular; }
    public double getSaldo()   { return saldo; }

    
    public String depositar(double valor) {
        if (valor <= 0) return "Valor de deposito invalido.";
        saldo += valor;
        return String.format("Deposito de R$ %.2f realizado. Novo saldo: R$ %.2f", valor, saldo);
    }

    
    public String sacar(double valor) {
        if (valor <= 0) return "Valor de saque invalido.";
        if (valor > saldo) return "Saldo insuficiente.";
        saldo -= valor;
        return String.format("Saque de R$ %.2f realizado. Novo saldo: R$ %.2f", valor, saldo);
    }

    /**
     * MÉTODO ABSTRATO: cada subclasse implementa o cálculo
     * de tributo de forma diferente (polimorfismo).
     */
    @Override
    public abstract double calcularTributo();

    /**
     * MÉTODO ABSTRATO: retorna o tipo da conta como texto.
     * Sobrescrito em cada subclasse.
     */
    public abstract String getTipo();

    /**
     * SOBRESCRITA de toString() da classe Object.
     * Formata a exibição da conta em texto.
     */
    @Override
    public String toString() {
        return String.format("%s | %s | R$ %.2f", numero, titular, saldo);
    }
}

// ══════════════════════════════════════════════════════════════
// SUBCLASSE: ContaCorrente
// HERANÇA: estende Conta, herdando todos os seus atributos e métodos.
// Adiciona atributos próprios: limite e taxaMensal.
// SOBRESCRITA: implementa calcularTributo() e getTipo().
// ══════════════════════════════════════════════════════════════
class ContaCorrente extends Conta {

    private double limite;     // limite do cheque especial
    private double taxaMensal; // taxa de manutenção mensal da conta

    /**
     * CONSTRUTOR: chama super() para inicializar atributos de Conta,
     * depois inicializa os atributos específicos de ContaCorrente.
     */
    public ContaCorrente(String numero, String titular,
                         double saldo, double limite, double taxaMensal) {
        super(numero, titular, saldo); // chama construtor da superclasse
        this.limite     = limite;
        this.taxaMensal = taxaMensal;
    }

    public double getLimite()     { return limite; }
    public double getTaxaMensal() { return taxaMensal; }

    /**
     * SOBRESCRITA + POLIMORFISMO:
     * O tributo da conta corrente é a taxa mensal fixa de manutenção.
     */
    @Override
    public double calcularTributo() {
        return taxaMensal;
    }

    /**
     * SOBRESCRITA: retorna o tipo desta conta.
     */
    @Override
    public String getTipo() { return "Corrente"; }
}

// ══════════════════════════════════════════════════════════════
// SUBCLASSE: ContaPoupanca
// HERANÇA: estende Conta, herdando todos os seus atributos e métodos.
// Adiciona rendimento de juros e dia de aniversário.
// SOBRESCRITA: implementa calcularTributo() de forma diferente
// de ContaCorrente — demonstrando polimorfismo.
// ══════════════════════════════════════════════════════════════
class ContaPoupanca extends Conta {

    private double taxaRendimento; // taxa de rendimento mensal (ex: 0.005 = 0,5%)
    private int    diaAniversario; // dia do mês em que a conta rende

    /**
     * CONSTRUTOR: chama super() e inicializa atributos específicos.
     */
    public ContaPoupanca(String numero, String titular,
                         double saldo, double taxa, int diaAniv) {
        super(numero, titular, saldo);
        this.taxaRendimento = taxa;
        this.diaAniversario = diaAniv;
    }

    /**
     * Aplica rendimento de juros sobre o saldo atual.
     * Retorna mensagem com o valor dos juros aplicados.
     */
    public String renderJuros() {
        double juros = getSaldo() * taxaRendimento;
        depositar(juros);
        return String.format("Juros de R$ %.2f aplicados (%.2f%%).", juros, taxaRendimento * 100);
    }

    public double getTaxaRendimento() { return taxaRendimento; }
    public int    getDiaAniversario() { return diaAniversario; }

    /**
     * SOBRESCRITA + POLIMORFISMO:
     * O tributo da poupança é o IOF sobre o rendimento (0,38% do rendimento).
     * Cálculo diferente de ContaCorrente — demonstra polimorfismo.
     */
    @Override
    public double calcularTributo() {
        return getSaldo() * taxaRendimento * 0.0038;
    }

    /**
     * SOBRESCRITA: retorna o tipo desta conta.
     */
    @Override
    public String getTipo() { return "Poupanca"; }
}

// ══════════════════════════════════════════════════════════════
// CLASSE: Cliente
// RELACIONAMENTO: um Cliente possui uma lista de Contas (1:N).
// Demonstra o relacionamento entre objetos exigido pelo projeto.
// ══════════════════════════════════════════════════════════════
class Cliente {

    // ENCAPSULAMENTO: atributos privados
    private String      nome;
    private String      cpf;
    private List<Conta> contas; // RELACIONAMENTO: Cliente tem muitas Contas

    /**
     * CONSTRUTOR: inicializa o cliente com nome e CPF.
     * A lista de contas começa vazia.
     */
    public Cliente(String nome, String cpf) {
        this.nome   = nome;
        this.cpf    = cpf;
        this.contas = new ArrayList<>();
    }

    /** Associa uma conta ao cliente. */
    public void adicionarConta(Conta c) { contas.add(c); }

    public List<Conta> getContas() { return contas; }
    public String getNome()        { return nome; }
    public String getCpf()         { return cpf; }

    /** SOBRESCRITA de toString(). */
    @Override
    public String toString() {
        return String.format("Cliente: %s | CPF: %s | Contas: %d", nome, cpf, contas.size());
    }
}

// ══════════════════════════════════════════════════════════════
// CLASSE: Banco
// RELACIONAMENTO: o Banco agrega Contas e Clientes (1:N).
// Usa polimorfismo para operar sobre qualquer tipo de Conta
// sem precisar saber se é ContaCorrente ou ContaPoupanca.
// ══════════════════════════════════════════════════════════════
class Banco {

    // RELACIONAMENTO: Banco possui listas de Contas e Clientes
    private final List<Conta>    contas   = new ArrayList<>();
    private final List<Cliente>  clientes = new ArrayList<>();

    public void adicionarConta(Conta c)     { contas.add(c); }
    public void adicionarCliente(Cliente c) { clientes.add(c); }
    public List<Conta> getContas()          { return contas; }

    /**
     * Busca uma conta pelo número.
     * Retorna null se não encontrada.
     */
    public Conta buscar(String numero) {
        for (Conta c : contas) {
            if (c.getNumero().equals(numero)) return c;
        }
        return null;
    }

    /**
     * Calcula o total de tributos de todas as contas.
     * POLIMORFISMO: chama calcularTributo() sem saber o tipo concreto.
     */
    public double totalTributos() {
        double total = 0;
        for (Conta c : contas) {
            total += c.calcularTributo(); // polimorfismo em ação
        }
        return total;
    }
}

// ══════════════════════════════════════════════════════════════
// CLASSE PRINCIPAL: SistemaBancarioFX
// Interface gráfica JavaFX com menu funcional completo.
// Demonstra entrada de dados, processamento e saída de resultados.
// ══════════════════════════════════════════════════════════════
public class SistemaBancarioFX extends Application {

    // Objetos principais do sistema
    private final Banco banco = new Banco();
    private final ObservableList<ContaRow> listaContas = FXCollections.observableArrayList();
    private Label labelStatus; // exibe mensagens de retorno ao usuário

    // ── MODELO PARA A TABELA (JavaFX TableView) ───────────────
    /**
     * ContaRow: classe interna que representa uma linha da tabela.
     * Usa StringProperty para atualização automática da UI.
     */
    public static class ContaRow {
        private final StringProperty numero  = new SimpleStringProperty();
        private final StringProperty titular = new SimpleStringProperty();
        private final StringProperty tipo    = new SimpleStringProperty();
        private final StringProperty saldo   = new SimpleStringProperty();
        private final StringProperty tributo = new SimpleStringProperty();

        public ContaRow(Conta c) { atualizar(c); }

        /** Atualiza os valores da linha com os dados atuais da conta. */
        public void atualizar(Conta c) {
            numero.set(c.getNumero());
            titular.set(c.getTitular());
            tipo.set(c.getTipo());
            saldo.set(String.format("R$ %.2f", c.getSaldo()));
            tributo.set(String.format("R$ %.2f", c.calcularTributo()));
        }

        // Getters obrigatórios para o TableView funcionar
        public StringProperty numeroProperty()  { return numero; }
        public StringProperty titularProperty() { return titular; }
        public StringProperty tipoProperty()    { return tipo; }
        public StringProperty saldoProperty()   { return saldo; }
        public StringProperty tributoProperty() { return tributo; }
    }

    /** Ponto de entrada da interface gráfica JavaFX. */
    @Override
    public void start(Stage stage) {
        popularExemplos(); // carrega dados de exemplo

        // Layout principal em bordas (topo, esquerda, centro, rodapé)
        BorderPane root = new BorderPane();
        root.setStyle("-fx-background-color: #0f1923;");

        root.setTop(criarHeader());
        root.setLeft(criarPainel());
        root.setCenter(criarTabela());
        root.setBottom(criarRodape());

        Scene scene = new Scene(root, 1050, 680);
        stage.setTitle("Sistema Bancario POO");
        stage.setScene(scene);
        stage.show();
    }

    // ── HEADER ───────────────────────────────────────────────
    private HBox criarHeader() {
        HBox hb = new HBox();
        hb.setStyle("-fx-background-color: #0a1520; -fx-border-color: #1e3a5f; -fx-border-width: 0 0 1 0;");
        hb.setPadding(new Insets(16, 24, 16, 24));
        hb.setAlignment(Pos.CENTER_LEFT);
        hb.setSpacing(12);

        Label icon   = new Label("🏦");
        icon.setStyle("-fx-font-size: 24px;");

        Label titulo = new Label("Sistema Bancario");
        titulo.setStyle("-fx-font-size: 20px; -fx-font-weight: bold; -fx-text-fill: #e8f4fd;");

        Label sub = new Label("Programacao Orientada a Objetos — POO");
        sub.setStyle("-fx-font-size: 12px; -fx-text-fill: #4a90b8;");

        Region spacer = new Region();
        HBox.setHgrow(spacer, Priority.ALWAYS);

        labelStatus = new Label("Pronto");
        labelStatus.setStyle("-fx-font-size: 12px; -fx-text-fill: #27ae60; " +
                             "-fx-background-color: #0d2b1a; -fx-padding: 4 12; " +
                             "-fx-border-color: #1e5c34; -fx-border-radius: 20; -fx-background-radius: 20;");

        VBox titles = new VBox(2, titulo, sub);
        hb.getChildren().addAll(icon, titles, spacer, labelStatus);
        return hb;
    }

    // ── PAINEL ESQUERDO (formulários + botões) ───────────────
    private ScrollPane criarPainel() {
        VBox painel = new VBox(12);
        painel.setPrefWidth(320);
        painel.setPadding(new Insets(16));
        painel.setStyle("-fx-background-color: #0d1f2d;");

        painel.getChildren().addAll(
            secaoCadastroCC(),
            separador(),
            secaoCadastroCP(),
            separador(),
            secaoCliente(),
            separador(),
            secaoOperacoes(),
            separador(),
            secaoRelatorio()
        );

        ScrollPane sp = new ScrollPane(painel);
        sp.setFitToWidth(true);
        sp.setStyle("-fx-background-color: #0d1f2d; -fx-background: #0d1f2d;");
        sp.setHbarPolicy(ScrollPane.ScrollBarPolicy.NEVER);
        return sp;
    }

    // ── SEÇÃO: Nova Conta Corrente ───────────────────────────
    private VBox secaoCadastroCC() {
        Label titulo = labelSecao("+ Nova Conta Corrente");

        TextField fNumero  = campo("Numero (ex: 001-1)");
        TextField fTitular = campo("Nome do titular");
        TextField fSaldo   = campo("Saldo inicial (R$)");
        TextField fLimite  = campo("Limite cheque especial (R$)");
        TextField fTaxa    = campo("Taxa mensal (R$)");

        Button btn = botao("Cadastrar Conta Corrente", "#1a6b3c", "#27ae60");
        btn.setOnAction(e -> {
            try {
                // ENTRADA DE DADOS: leitura e validação dos campos
                ContaCorrente cc = new ContaCorrente(
                    fNumero.getText().trim(),
                    fTitular.getText().trim(),
                    Double.parseDouble(fSaldo.getText().replace(",",".")),
                    Double.parseDouble(fLimite.getText().replace(",",".")),
                    Double.parseDouble(fTaxa.getText().replace(",","."))
                );
                // PROCESSAMENTO: adiciona ao banco e à tabela
                banco.adicionarConta(cc);
                listaContas.add(new ContaRow(cc));
                // SAÍDA: mensagem de confirmação
                status("Conta Corrente " + cc.getNumero() + " cadastrada!", true);
                fNumero.clear(); fTitular.clear(); fSaldo.clear(); fLimite.clear(); fTaxa.clear();
            } catch (Exception ex) {
                status("Preencha todos os campos corretamente.", false);
            }
        });

        return new VBox(6, titulo, fNumero, fTitular, fSaldo, fLimite, fTaxa, btn);
    }

    // ── SEÇÃO: Nova Conta Poupança ───────────────────────────
    private VBox secaoCadastroCP() {
        Label titulo = labelSecao("$ Nova Conta Poupanca");

        TextField fNumero  = campo("Numero (ex: 002-2)");
        TextField fTitular = campo("Nome do titular");
        TextField fSaldo   = campo("Saldo inicial (R$)");
        TextField fTaxa    = campo("Taxa de rendimento (ex: 0.005)");
        TextField fDia     = campo("Dia do aniversario (1-28)");

        Button btn = botao("Cadastrar Conta Poupanca", "#1a3a6b", "#2980b9");
        btn.setOnAction(e -> {
            try {
                ContaPoupanca cp = new ContaPoupanca(
                    fNumero.getText().trim(),
                    fTitular.getText().trim(),
                    Double.parseDouble(fSaldo.getText().replace(",",".")),
                    Double.parseDouble(fTaxa.getText().replace(",",".")),
                    Integer.parseInt(fDia.getText().trim())
                );
                banco.adicionarConta(cp);
                listaContas.add(new ContaRow(cp));
                status("Conta Poupanca " + cp.getNumero() + " cadastrada!", true);
                fNumero.clear(); fTitular.clear(); fSaldo.clear(); fTaxa.clear(); fDia.clear();
            } catch (Exception ex) {
                status("Preencha todos os campos corretamente.", false);
            }
        });

        return new VBox(6, titulo, fNumero, fTitular, fSaldo, fTaxa, fDia, btn);
    }

    // ── SEÇÃO: Cadastro de Cliente ───────────────────────────
    // RELACIONAMENTO: demonstra vínculo entre Cliente e Conta
    private VBox secaoCliente() {
        Label titulo = labelSecao("👤 Vincular Cliente a Conta");

        TextField fNome  = campo("Nome do cliente");
        TextField fCpf   = campo("CPF (ex: 123.456.789-00)");
        TextField fConta = campo("Numero da conta a vincular");

        Button btn = botao("Cadastrar e Vincular Cliente", "#2a1a0a", "#e67e22");
        btn.setOnAction(e -> {
            try {
                // PROCESSAMENTO: cria cliente e vincula à conta
                Cliente cli = new Cliente(fNome.getText().trim(), fCpf.getText().trim());
                Conta c = banco.buscar(fConta.getText().trim());
                if (c == null) {
                    status("Conta nao encontrada para vincular.", false);
                    return;
                }
                cli.adicionarConta(c);   // RELACIONAMENTO: Cliente -> Conta
                banco.adicionarCliente(cli);
                // SAÍDA: confirmação com dados do cliente
                status("Cliente " + cli.getNome() + " vinculado a conta " + c.getNumero(), true);
                fNome.clear(); fCpf.clear(); fConta.clear();
            } catch (Exception ex) {
                status("Preencha todos os campos corretamente.", false);
            }
        });

        return new VBox(6, titulo, fNome, fCpf, fConta, btn);
    }

    // ── SEÇÃO: Operações ─────────────────────────────────────
    private VBox secaoOperacoes() {
        Label titulo = labelSecao("Operacoes Bancarias");

        TextField fNumero = campo("Numero da conta");
        TextField fValor  = campo("Valor (R$)");

        Button btnDep   = botao("Depositar",              "#1a4a1a", "#2ecc71");
        Button btnSaq   = botao("Sacar",                  "#4a1a1a", "#e74c3c");
        Button btnJuros = botao("Aplicar Juros (Poupanca)", "#2a1a4a", "#9b59b6");

        // ENTRADA → PROCESSAMENTO → SAÍDA
        btnDep.setOnAction(e   -> operacao(fNumero, fValor, "depositar"));
        btnSaq.setOnAction(e   -> operacao(fNumero, fValor, "sacar"));

        // instanceof com cast explícito (compatível com Java 15)
        btnJuros.setOnAction(e -> {
            Conta c = banco.buscar(fNumero.getText().trim());
            if (c instanceof ContaPoupanca) {
                ContaPoupanca cp = (ContaPoupanca) c; // cast explícito Java 15
                String msg = cp.renderJuros();
                atualizarLinha(c);
                status(msg, true);
            } else {
                status("Conta nao encontrada ou nao e poupanca.", false);
            }
        });

        return new VBox(6, titulo, fNumero, fValor, btnDep, btnSaq, btnJuros);
    }

    // ── SEÇÃO: Relatório ─────────────────────────────────────
    private VBox secaoRelatorio() {
        Label titulo = labelSecao("Relatorios");

        TextField fNum  = campo("Numero da conta");
        Button btnExt   = botao("Extrato por Conta",     "#0a2a3a", "#1abc9c");
        Button btnTrib  = botao("Total de Tributos",     "#3a2a0a", "#e67e22");

        // Extrato individual: SAÍDA de dados da conta
        btnExt.setOnAction(e -> {
            Conta c = banco.buscar(fNum.getText().trim());
            if (c != null) {
                mostrarAlerta("Extrato — " + c.getNumero(),
                    String.format(
                        "Titular: %s\nTipo: %s\nSaldo: R$ %.2f\nTributo mensal: R$ %.2f",
                        c.getTitular(), c.getTipo(), c.getSaldo(), c.calcularTributo()
                    ));
            } else {
                status("Conta nao encontrada.", false);
            }
        });

        // Total de tributos: POLIMORFISMO — itera Conta sem saber o tipo concreto
        btnTrib.setOnAction(e -> {
            double total = banco.totalTributos();
            mostrarAlerta("Total de Tributos do Banco",
                String.format("Soma de tributos de todas as contas:\n\nR$ %.2f / mes", total));
        });

        return new VBox(6, titulo, fNum, btnExt, btnTrib);
    }

    // ── TABELA CENTRAL ───────────────────────────────────────
    private VBox criarTabela() {
        TableView<ContaRow> tabela = new TableView<>(listaContas);
        tabela.setStyle("-fx-background-color: #0d1f2d; -fx-border-color: #1e3a5f;");
        tabela.setColumnResizePolicy(TableView.CONSTRAINED_RESIZE_POLICY);

        // Colunas da tabela mapeadas aos atributos de ContaRow
        tabela.getColumns().addAll(
            coluna("Numero",  "numero",  110),
            coluna("Titular", "titular", 150),
            coluna("Tipo",    "tipo",     80),
            coluna("Saldo",   "saldo",   120),
            coluna("Tributo", "tributo", 120)
        );

        Label lbl = new Label("Contas Cadastradas no Banco");
        lbl.setStyle("-fx-font-size: 13px; -fx-font-weight: bold; " +
                     "-fx-text-fill: #4a90b8; -fx-padding: 12 16 8 16;");

        VBox vb = new VBox(0, lbl, tabela);
        VBox.setVgrow(tabela, Priority.ALWAYS);
        vb.setStyle("-fx-background-color: #0d1f2d;");
        return vb;
    }

    // ── RODAPÉ: exibe os conceitos POO utilizados ─────────────
    private HBox criarRodape() {
        HBox hb = new HBox();
        hb.setStyle("-fx-background-color: #0a1520; -fx-border-color: #1e3a5f; " +
                    "-fx-border-width: 1 0 0 0;");
        hb.setPadding(new Insets(8, 24, 8, 24));
        hb.setAlignment(Pos.CENTER_LEFT);
        hb.setSpacing(16);

        hb.getChildren().addAll(
            labelRodape("Interface: Tributavel"),
            labelRodape("Abstrata: Conta"),
            labelRodape("Heranca: ContaCorrente / ContaPoupanca"),
            labelRodape("Polimorfismo: calcularTributo()"),
            labelRodape("Relacao: Cliente → Conta → Banco")
        );
        return hb;
    }

    // ── HELPERS DE LÓGICA ────────────────────────────────────

    /** Executa depositar ou sacar e atualiza a tabela. */
    private void operacao(TextField fNum, TextField fVal, String tipo) {
        Conta c = banco.buscar(fNum.getText().trim());
        if (c == null) { status("Conta nao encontrada.", false); return; }
        try {
            double valor = Double.parseDouble(fVal.getText().replace(",","."));
            String msg = tipo.equals("depositar") ? c.depositar(valor) : c.sacar(valor);
            atualizarLinha(c);
            boolean ok = !msg.contains("invalido") && !msg.contains("insuficiente");
            status(msg, ok);
        } catch (Exception ex) {
            status("Valor invalido.", false);
        }
    }

    /** Atualiza os dados de uma linha na tabela sem recriar a lista. */
    private void atualizarLinha(Conta c) {
        for (ContaRow r : listaContas) {
            if (r.numeroProperty().get().equals(c.getNumero())) {
                r.atualizar(c);
                break;
            }
        }
        // Força atualização visual da tabela
        ObservableList<ContaRow> copia = FXCollections.observableArrayList(listaContas);
        listaContas.setAll(copia);
    }

    /** Exibe mensagem de status no header (verde = sucesso, vermelho = erro). */
    private void status(String msg, boolean ok) {
        labelStatus.setText(msg);
        labelStatus.setStyle("-fx-font-size: 12px; -fx-padding: 4 12; " +
            "-fx-border-radius: 20; -fx-background-radius: 20; " +
            (ok
                ? "-fx-text-fill: #27ae60; -fx-background-color: #0d2b1a; -fx-border-color: #1e5c34;"
                : "-fx-text-fill: #e74c3c; -fx-background-color: #2b0d0d; -fx-border-color: #5c1e1e;"));
    }

    /** Exibe um alerta informativo com título e mensagem. */
    private void mostrarAlerta(String titulo, String msg) {
        Alert a = new Alert(Alert.AlertType.INFORMATION);
        a.setTitle(titulo);
        a.setHeaderText(titulo);
        a.setContentText(msg);
        a.showAndWait();
    }

    // ── HELPERS DE UI ────────────────────────────────────────

    private TextField campo(String prompt) {
        TextField tf = new TextField();
        tf.setPromptText(prompt);
        tf.setStyle("-fx-background-color: #162636; -fx-border-color: #1e3a5f; " +
                    "-fx-border-radius: 6; -fx-background-radius: 6; " +
                    "-fx-text-fill: #cde; -fx-prompt-text-fill: #456; -fx-padding: 7 10;");
        return tf;
    }

    private Button botao(String texto, String bgBase, String bgHover) {
        Button b = new Button(texto);
        b.setMaxWidth(Double.MAX_VALUE);
        String base  = "-fx-background-color:" + bgBase  + ";-fx-text-fill:#e8f4fd;" +
                       "-fx-border-radius:6;-fx-background-radius:6;-fx-padding:8 12;" +
                       "-fx-font-size:12px;-fx-cursor:hand;";
        String hover = "-fx-background-color:" + bgHover + ";-fx-text-fill:#fff;" +
                       "-fx-border-radius:6;-fx-background-radius:6;-fx-padding:8 12;" +
                       "-fx-font-size:12px;-fx-cursor:hand;";
        b.setStyle(base);
        b.setOnMouseEntered(ev -> b.setStyle(hover));
        b.setOnMouseExited(ev  -> b.setStyle(base));
        return b;
    }

    private Label labelSecao(String txt) {
        Label l = new Label(txt);
        l.setStyle("-fx-font-size:12px;-fx-font-weight:bold;-fx-text-fill:#4a90b8;-fx-padding:4 0 2 0;");
        return l;
    }

    private Label labelRodape(String txt) {
        Label l = new Label(txt);
        l.setStyle("-fx-font-size:11px;-fx-text-fill:#2d5a7a;" +
                   "-fx-background-color:#0d1f2d;-fx-padding:3 8;" +
                   "-fx-border-color:#1e3a5f;-fx-border-radius:4;-fx-background-radius:4;");
        return l;
    }

    private Separator separador() {
        Separator s = new Separator();
        s.setStyle("-fx-background-color:#1e3a5f;");
        return s;
    }

    private TableColumn<ContaRow, String> coluna(String titulo, String prop, double largura) {
        TableColumn<ContaRow, String> col = new TableColumn<>(titulo);
        col.setCellValueFactory(new PropertyValueFactory<>(prop));
        col.setPrefWidth(largura);
        return col;
    }

    /** Popula o sistema com dados de exemplo para demonstração imediata. */
    private void popularExemplos() {
        // Contas de exemplo
        ContaCorrente cc = new ContaCorrente("001-1", "Ana Silva",   1500.0, 500.0, 12.50);
        ContaPoupanca cp = new ContaPoupanca("002-2", "Carlos Lima", 8000.0, 0.005, 10);

        banco.adicionarConta(cc);
        banco.adicionarConta(cp);

        // Clientes vinculados às contas — demonstra relacionamento entre objetos
        Cliente ana    = new Cliente("Ana Silva",   "123.456.789-00");
        Cliente carlos = new Cliente("Carlos Lima", "987.654.321-00");
        ana.adicionarConta(cc);
        carlos.adicionarConta(cp);
        banco.adicionarCliente(ana);
        banco.adicionarCliente(carlos);

        // Adiciona à tabela visual
        listaContas.add(new ContaRow(cc));
        listaContas.add(new ContaRow(cp));
    }

    /** Método main: ponto de entrada do programa. */
    public static void main(String[] args) {
        launch(args); // inicia a aplicação JavaFX
    }
}