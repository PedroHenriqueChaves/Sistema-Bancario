package sistemabancariofx;

import javafx.application.Application;
import javafx.beans.property.SimpleStringProperty;
import javafx.beans.property.StringProperty;
import javafx.collections.FXCollections;
import javafx.collections.ObservableList;
import javafx.geometry.Insets;
import javafx.geometry.Pos;
import javafx.scene.Scene;
import javafx.scene.control.Alert;
import javafx.scene.control.Button;
import javafx.scene.control.Label;
import javafx.scene.control.ScrollPane;
import javafx.scene.control.Separator;
import javafx.scene.control.TableColumn;
import javafx.scene.control.TableView;
import javafx.scene.control.cell.PropertyValueFactory;
import javafx.scene.control.TextField;
import javafx.scene.layout.BorderPane;
import javafx.scene.layout.HBox;
import javafx.scene.layout.Priority;
import javafx.scene.layout.Region;
import javafx.scene.layout.VBox;
import javafx.stage.Stage;
import sistemabancariofx.modelo.Banco;
import sistemabancariofx.modelo.Cliente;
import sistemabancariofx.modelo.Conta;
import sistemabancariofx.modelo.ContaCorrente;
import sistemabancariofx.modelo.ContaPoupanca;
import sistemabancariofx.modelo.OperacaoBancariaException;
import sistemabancariofx.servico.MoedaUtil;

import java.math.BigDecimal;

/**
 * Ponto de entrada da aplicação JavaFX do Sistema Bancário.
 */
public class SistemaBancarioFX extends Application {

    private final Banco banco = new Banco();
    private final ObservableList<ContaRow> listaContas = FXCollections.observableArrayList();
    private Label labelStatus;

    public static class ContaRow {
        private final StringProperty numero = new SimpleStringProperty();
        private final StringProperty titular = new SimpleStringProperty();
        private final StringProperty tipo = new SimpleStringProperty();
        private final StringProperty saldo = new SimpleStringProperty();
        private final StringProperty tributo = new SimpleStringProperty();

        public ContaRow(Conta c) {
            atualizar(c);
        }

        public void atualizar(Conta c) {
            numero.set(c.getNumero());
            titular.set(c.getTitular());
            tipo.set(c.getTipo());
            saldo.set(MoedaUtil.formatar(c.getSaldo()));
            tributo.set(MoedaUtil.formatar(c.calcularTributo()));
        }

        public StringProperty numeroProperty() { return numero; }
        public StringProperty titularProperty() { return titular; }
        public StringProperty tipoProperty() { return tipo; }
        public StringProperty saldoProperty() { return saldo; }
        public StringProperty tributoProperty() { return tributo; }
    }

    @Override
    public void start(Stage stage) {
        popularExemplos();

        BorderPane root = new BorderPane();
        root.setStyle("-fx-background-color: #0f1923;");

        root.setTop(criarHeader());
        root.setLeft(criarPainel());
        root.setCenter(criarTabela());
        root.setBottom(criarRodape());

        Scene scene = new Scene(root, 1050, 680);
        stage.setTitle("Sistema Bancário POO");
        stage.setScene(scene);
        stage.show();
    }

    private HBox criarHeader() {
        HBox hb = new HBox();
        hb.setStyle("-fx-background-color: #0a1520; -fx-border-color: #1e3a5f; -fx-border-width: 0 0 1 0;");
        hb.setPadding(new Insets(16, 24, 16, 24));
        hb.setAlignment(Pos.CENTER_LEFT);
        hb.setSpacing(12);

        Label icon = new Label("🏦");
        icon.setStyle("-fx-font-size: 24px;");

        Label titulo = new Label("Sistema Bancário");
        titulo.setStyle("-fx-font-size: 20px; -fx-font-weight: bold; -fx-text-fill: #e8f4fd;");

        Label sub = new Label("Programação Orientada a Objetos — POO");
        sub.setStyle("-fx-font-size: 12px; -fx-text-fill: #4a90b8;");

        Region spacer = new Region();
        HBox.setHgrow(spacer, Priority.ALWAYS);

        labelStatus = new Label("Pronto");
        labelStatus.setStyle("-fx-font-size: 12px; -fx-text-fill: #27ae60; "
                + "-fx-background-color: #0d2b1a; -fx-padding: 4 12; "
                + "-fx-border-color: #1e5c34; -fx-border-radius: 20; -fx-background-radius: 20;");

        VBox titles = new VBox(2, titulo, sub);
        hb.getChildren().addAll(icon, titles, spacer, labelStatus);
        return hb;
    }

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

    private VBox secaoCadastroCC() {
        Label titulo = labelSecao("+ Nova Conta Corrente");

        TextField fNumero = campo("Número (ex: 001-1)");
        TextField fTitular = campo("Nome do titular");
        TextField fSaldo = campo("Saldo inicial (R$)");
        TextField fLimite = campo("Limite cheque especial (R$)");
        TextField fTaxa = campo("Taxa mensal (R$)");

        Button btn = botao("Cadastrar Conta Corrente", "#1a6b3c", "#27ae60");
        btn.setOnAction(e -> {
            try {
                ContaCorrente cc = new ContaCorrente(
                    fNumero.getText(),
                    fTitular.getText(),
                    MoedaUtil.parseDecimal(fSaldo.getText(), "Saldo inicial"),
                    MoedaUtil.parseDecimal(fLimite.getText(), "Limite"),
                    MoedaUtil.parseDecimal(fTaxa.getText(), "Taxa mensal")
                );
                banco.adicionarConta(cc);
                listaContas.add(new ContaRow(cc));
                status("Conta Corrente " + cc.getNumero() + " cadastrada!", true);
                fNumero.clear(); fTitular.clear(); fSaldo.clear(); fLimite.clear(); fTaxa.clear();
            } catch (OperacaoBancariaException ex) {
                status(ex.getMessage(), false);
            }
        });

        return new VBox(6, titulo, fNumero, fTitular, fSaldo, fLimite, fTaxa, btn);
    }

    private VBox secaoCadastroCP() {
        Label titulo = labelSecao("$ Nova Conta Poupança");

        TextField fNumero = campo("Número (ex: 002-2)");
        TextField fTitular = campo("Nome do titular");
        TextField fSaldo = campo("Saldo inicial (R$)");
        TextField fTaxa = campo("Taxa de rendimento (ex: 0.005)");
        TextField fDia = campo("Dia do aniversário (1-28)");

        Button btn = botao("Cadastrar Conta Poupança", "#1a3a6b", "#2980b9");
        btn.setOnAction(e -> {
            try {
                ContaPoupanca cp = new ContaPoupanca(
                    fNumero.getText(),
                    fTitular.getText(),
                    MoedaUtil.parseDecimal(fSaldo.getText(), "Saldo inicial"),
                    MoedaUtil.parseDecimal(fTaxa.getText(), "Taxa de rendimento"),
                    MoedaUtil.parseInteiro(fDia.getText(), "Dia de aniversário")
                );
                banco.adicionarConta(cp);
                listaContas.add(new ContaRow(cp));
                status("Conta Poupança " + cp.getNumero() + " cadastrada!", true);
                fNumero.clear(); fTitular.clear(); fSaldo.clear(); fTaxa.clear(); fDia.clear();
            } catch (OperacaoBancariaException ex) {
                status(ex.getMessage(), false);
            }
        });

        return new VBox(6, titulo, fNumero, fTitular, fSaldo, fTaxa, fDia, btn);
    }

    private VBox secaoCliente() {
        Label titulo = labelSecao("👤 Vincular Cliente a Conta");

        TextField fNome = campo("Nome do cliente");
        TextField fCpf = campo("CPF (ex: 123.456.789-00)");
        TextField fConta = campo("Número da conta a vincular");

        Button btn = botao("Cadastrar e Vincular Cliente", "#2a1a0a", "#e67e22");
        btn.setOnAction(e -> {
            try {
                Cliente cli = new Cliente(fNome.getText(), fCpf.getText());
                Conta c = banco.buscar(fConta.getText());
                if (c == null) {
                    status("Conta não encontrada para vincular.", false);
                    return;
                }
                cli.adicionarConta(c);
                banco.adicionarCliente(cli);
                status("Cliente " + cli.getNome() + " vinculado à conta " + c.getNumero(), true);
                fNome.clear(); fCpf.clear(); fConta.clear();
            } catch (OperacaoBancariaException ex) {
                status(ex.getMessage(), false);
            }
        });

        return new VBox(6, titulo, fNome, fCpf, fConta, btn);
    }

    private VBox secaoOperacoes() {
        Label titulo = labelSecao("Operações Bancárias");

        TextField fNumero = campo("Número da conta");
        TextField fValor = campo("Valor (R$)");

        Button btnDep = botao("Depositar", "#1a4a1a", "#2ecc71");
        Button btnSaq = botao("Sacar", "#4a1a1a", "#e74c3c");
        Button btnJuros = botao("Aplicar Juros (Poupança)", "#2a1a4a", "#9b59b6");

        btnDep.setOnAction(e -> operacao(fNumero, fValor, true));
        btnSaq.setOnAction(e -> operacao(fNumero, fValor, false));

        btnJuros.setOnAction(e -> {
            Conta c = banco.buscar(fNumero.getText());
            if (c instanceof ContaPoupanca) {
                ContaPoupanca cp = (ContaPoupanca) c;
                BigDecimal juros = cp.renderJuros();
                atualizarLinha(c);
                status("Juros de " + MoedaUtil.formatar(juros) + " aplicados.", true);
            } else {
                status("Conta não encontrada ou não é poupança.", false);
            }
        });

        return new VBox(6, titulo, fNumero, fValor, btnDep, btnSaq, btnJuros);
    }

    private VBox secaoRelatorio() {
        Label titulo = labelSecao("Relatórios");

        TextField fNum = campo("Número da conta");
        Button btnExt = botao("Extrato por Conta", "#0a2a3a", "#1abc9c");
        Button btnTrib = botao("Total de Tributos", "#3a2a0a", "#e67e22");

        btnExt.setOnAction(e -> {
            Conta c = banco.buscar(fNum.getText());
            if (c != null) {
                mostrarAlerta("Extrato — " + c.getNumero(),
                    String.format(
                        "Titular: %s\nTipo: %s\nSaldo: %s\nTributo mensal: %s",
                        c.getTitular(), c.getTipo(),
                        MoedaUtil.formatar(c.getSaldo()),
                        MoedaUtil.formatar(c.calcularTributo())
                    ));
            } else {
                status("Conta não encontrada.", false);
            }
        });

        btnTrib.setOnAction(e -> {
            BigDecimal total = banco.totalTributos();
            mostrarAlerta("Total de Tributos do Banco",
                "Soma de tributos de todas as contas:\n\n" + MoedaUtil.formatar(total) + " / mês");
        });

        return new VBox(6, titulo, fNum, btnExt, btnTrib);
    }

    @SuppressWarnings("unchecked")
    private VBox criarTabela() {
        TableView<ContaRow> tabela = new TableView<>(listaContas);
        tabela.setStyle("-fx-background-color: #0d1f2d; -fx-border-color: #1e3a5f;");
        tabela.setColumnResizePolicy(TableView.CONSTRAINED_RESIZE_POLICY);

        tabela.getColumns().addAll(
            coluna("Número", "numero", 110),
            coluna("Titular", "titular", 150),
            coluna("Tipo", "tipo", 80),
            coluna("Saldo", "saldo", 120),
            coluna("Tributo", "tributo", 120)
        );

        Label lbl = new Label("Contas Cadastradas no Banco");
        lbl.setStyle("-fx-font-size: 13px; -fx-font-weight: bold; "
                + "-fx-text-fill: #4a90b8; -fx-padding: 12 16 8 16;");

        VBox vb = new VBox(0, lbl, tabela);
        VBox.setVgrow(tabela, Priority.ALWAYS);
        vb.setStyle("-fx-background-color: #0d1f2d;");
        return vb;
    }

    private HBox criarRodape() {
        HBox hb = new HBox();
        hb.setStyle("-fx-background-color: #0a1520; -fx-border-color: #1e3a5f; "
                + "-fx-border-width: 1 0 0 0;");
        hb.setPadding(new Insets(8, 24, 8, 24));
        hb.setAlignment(Pos.CENTER_LEFT);
        hb.setSpacing(16);

        hb.getChildren().addAll(
            labelRodape("Interface: Tributável"),
            labelRodape("Abstrata: Conta"),
            labelRodape("Herança: ContaCorrente / ContaPoupanca"),
            labelRodape("Polimorfismo: calcularTributo()"),
            labelRodape("Relação: Cliente → Conta → Banco")
        );
        return hb;
    }

    private void operacao(TextField fNum, TextField fVal, boolean deposito) {
        Conta c = banco.buscar(fNum.getText());
        if (c == null) {
            status("Conta não encontrada.", false);
            return;
        }
        try {
            BigDecimal valor = MoedaUtil.parseDecimal(fVal.getText(), "Valor");
            BigDecimal novoSaldo = deposito ? c.depositar(valor) : c.sacar(valor);
            atualizarLinha(c);
            String acao = deposito ? "Depósito" : "Saque";
            status(acao + " de " + MoedaUtil.formatar(valor)
                    + " realizado. Novo saldo: " + MoedaUtil.formatar(novoSaldo), true);
        } catch (OperacaoBancariaException ex) {
            status(ex.getMessage(), false);
        }
    }

    private void atualizarLinha(Conta c) {
        for (ContaRow r : listaContas) {
            if (r.numeroProperty().get().equals(c.getNumero())) {
                r.atualizar(c);
                break;
            }
        }
    }

    private void status(String msg, boolean ok) {
        labelStatus.setText(msg);
        labelStatus.setStyle("-fx-font-size: 12px; -fx-padding: 4 12; "
            + "-fx-border-radius: 20; -fx-background-radius: 20; "
            + (ok
                ? "-fx-text-fill: #27ae60; -fx-background-color: #0d2b1a; -fx-border-color: #1e5c34;"
                : "-fx-text-fill: #e74c3c; -fx-background-color: #2b0d0d; -fx-border-color: #5c1e1e;"));
    }

    private void mostrarAlerta(String titulo, String msg) {
        Alert a = new Alert(Alert.AlertType.INFORMATION);
        a.setTitle(titulo);
        a.setHeaderText(titulo);
        a.setContentText(msg);
        a.showAndWait();
    }

    private TextField campo(String prompt) {
        TextField tf = new TextField();
        tf.setPromptText(prompt);
        tf.setStyle("-fx-background-color: #162636; -fx-border-color: #1e3a5f; "
                + "-fx-border-radius: 6; -fx-background-radius: 6; "
                + "-fx-text-fill: #cde; -fx-prompt-text-fill: #456; -fx-padding: 7 10;");
        return tf;
    }

    private Button botao(String texto, String bgBase, String bgHover) {
        Button b = new Button(texto);
        b.setMaxWidth(Double.MAX_VALUE);
        String base = "-fx-background-color:" + bgBase + ";-fx-text-fill:#e8f4fd;"
                + "-fx-border-radius:6;-fx-background-radius:6;-fx-padding:8 12;"
                + "-fx-font-size:12px;-fx-cursor:hand;";
        String hover = "-fx-background-color:" + bgHover + ";-fx-text-fill:#fff;"
                + "-fx-border-radius:6;-fx-background-radius:6;-fx-padding:8 12;"
                + "-fx-font-size:12px;-fx-cursor:hand;";
        b.setStyle(base);
        b.setOnMouseEntered(ev -> b.setStyle(hover));
        b.setOnMouseExited(ev -> b.setStyle(base));
        return b;
    }

    private Label labelSecao(String txt) {
        Label l = new Label(txt);
        l.setStyle("-fx-font-size:12px;-fx-font-weight:bold;-fx-text-fill:#4a90b8;-fx-padding:4 0 2 0;");
        return l;
    }

    private Label labelRodape(String txt) {
        Label l = new Label(txt);
        l.setStyle("-fx-font-size:11px;-fx-text-fill:#2d5a7a;"
                + "-fx-background-color:#0d1f2d;-fx-padding:3 8;"
                + "-fx-border-color:#1e3a5f;-fx-border-radius:4;-fx-background-radius:4;");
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

    private void popularExemplos() {
        ContaCorrente cc = new ContaCorrente(
                "001-1", "Ana Silva",
                new BigDecimal("1500.00"), new BigDecimal("500.00"), new BigDecimal("12.50"));
        ContaPoupanca cp = new ContaPoupanca(
                "002-2", "Carlos Lima",
                new BigDecimal("8000.00"), new BigDecimal("0.005"), 10);

        banco.adicionarConta(cc);
        banco.adicionarConta(cp);

        Cliente ana = new Cliente("Ana Silva", "123.456.789-00");
        Cliente carlos = new Cliente("Carlos Lima", "987.654.321-00");
        ana.adicionarConta(cc);
        carlos.adicionarConta(cp);
        banco.adicionarCliente(ana);
        banco.adicionarCliente(carlos);

        listaContas.add(new ContaRow(cc));
        listaContas.add(new ContaRow(cp));
    }

    public static void main(String[] args) {
        launch(args);
    }
}
