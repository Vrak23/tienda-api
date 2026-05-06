<?xml version='1.0' encoding='UTF-8' ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"
      xmlns:h="http://xmlns.jcp.org/jsf/html"
      xmlns:f="http://xmlns.jcp.org/jsf/core">
<h:head>
    <title>Doctores</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eaf0fb; margin: 0; }
        .header { background: #6f42c1; color: white; padding: 16px 30px; font-size: 20px; font-weight: bold; }
        .container { max-width: 780px; margin: 30px auto; background: white; border-radius: 10px; box-shadow: 0 3px 12px rgba(0,0,0,0.1); padding: 35px; }
        h2 { font-size: 17px; color: #6f42c1; border-bottom: 2px solid #6f42c1; padding-bottom: 8px; margin-bottom: 20px; }
        td { padding: 9px 10px; font-size: 14px; }
        input { width: 270px; padding: 8px 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 14px; }
        input:focus { border-color: #6f42c1; outline: none; }
        .btn { background: #6f42c1; color: white; padding: 9px 24px; border: none; border-radius: 5px; font-size: 14px; cursor: pointer; margin-top: 8px; }
        .btn:hover { background: #5a32a3; }
        a.link { display: inline-block; margin-top: 20px; background: #5f6368; color: white; padding: 9px 22px; border-radius: 5px; text-decoration: none; font-size: 14px; }
        a.link:hover { background: #3c4043; }
        .msg { color: #34a853; font-weight: bold; margin-bottom: 15px; }
        hr { border: none; border-top: 1px solid #e8eaed; margin: 25px 0; }
        table.lista { width: 100%; border-collapse: collapse; font-size: 14px; }
        table.lista th { background: #6f42c1; color: white; padding: 11px 14px; text-align: left; font-weight: normal; }
        table.lista td { padding: 10px 14px; border-bottom: 1px solid #e8eaed; }
        table.lista tr:hover td { background: #f1f3f4; }
    </style>
</h:head>
<h:body>
    <div class="header">Sistema Hospitalario</div>
    <div class="container">
        <h2>Registrar Doctor</h2>
        <h:form>
            <h:messages styleClass="msg"/>
            <table>
                <tr>
                    <td>Nombre:</td>
                    <td><h:inputText value="#{doctorBean.doctor.nombre}" required="true"/></td>
                </tr>
                <tr>
                    <td>Especialidad:</td>
                    <td><h:inputText value="#{doctorBean.doctor.especialidad}" required="true"/></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <h:commandButton value="Guardar" action="#{doctorBean.guardar}" styleClass="btn"/>
                    </td>
                </tr>
            </table>
        </h:form>
        <hr/>
        <h2>Lista de Doctores</h2>
        <h:dataTable value="#{doctorBean.listaDoctores}" var="d" styleClass="lista">
            <h:column><f:facet name="header">Nombre</f:facet>#{d.nombre}</h:column>
            <h:column><f:facet name="header">Especialidad</f:facet>#{d.especialidad}</h:column>
        </h:dataTable>
        <h:link value="Regresar" outcome="index" styleClass="link"/>
    </div>
</h:body>
</html>