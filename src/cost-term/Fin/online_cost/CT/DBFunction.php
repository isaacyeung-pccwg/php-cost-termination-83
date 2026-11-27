<?php
//include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
global $logger;

function mysqli_prepared_query($sql, $params = false) {
  global $insightDBLink;
  global $logger;
  $result = false;
  try {

    if($stmt = mysqli_prepare($insightDBLink, $sql)) {
      if ($params && sizeof($params)) {
        $bindParamsMethod = new ReflectionMethod('mysqli_stmt', 'bind_param');
        $bindParamsReferences = [];

        $typeDefinitionString = array_shift($params);
        foreach ($params as $key => $value) {
          $bindParamsReferences[$key] = &$params[$key];
        }
        array_unshift($bindParamsReferences, $typeDefinitionString);
        $bindParamsMethod->invokeArgs($stmt, $bindParamsReferences);
      }
      if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
      }
      mysqli_stmt_close($stmt);
    }
  } catch (Exception $e) {
    $logger->debug("failed to query, sql=$sql");
    $logger->info($e->getMessage());
  }

  return $result;
}

function generate_argument_placeholders($count) {
  return implode(",", array_fill(0, $count, "?"));
}

function generate_param_types($type, $count) {
  return str_repeat($type, $count);
}

function prepare_param_array(...$items) {
  $params = [];
  foreach($items as $item) {
    if (is_array($item)) {
      $params = array_merge($params, $item);
    } else {
      $params []= $item;
    }
  }
  return $params;
}

function mysqli_prepared_select_column($sql, $params = false, $field = 0) {
  $result = mysqli_prepared_query($sql, $params);
  if ($result) {
      $arr = mysqli_fetch_array($result);
      if ($arr && isset($arr[$field])) {
          return $arr[$field];
      }
  }
  return null;
}

function mysqli_prepared_query_auto_param($sql, ...$params)
{
    global $insightDBLink;
    global $logger;
    $result = false;
    try {
        if ($stmt = mysqli_prepare($insightDBLink, $sql)) {
            if ($params && sizeof($params)) {
                $flatten_params = array_flatten($params);
                if ($flatten_params && sizeof($flatten_params)) {
                    $bindParamsMethod = new ReflectionMethod('mysqli_stmt', 'bind_param');
                    $bindParamsReferences = [];

                    $typeDefinitionString = str_repeat("s", count($flatten_params));
                    foreach ($flatten_params as $key => $value) {
                        $bindParamsReferences[$key] = &$flatten_params[$key];
                    }
                    array_unshift($bindParamsReferences, $typeDefinitionString);
                    $bindParamsMethod->invokeArgs($stmt, $bindParamsReferences);
                }
            }
            if (mysqli_stmt_execute($stmt)) {
                $result = mysqli_stmt_get_result($stmt);
            }
            mysqli_stmt_close($stmt);
        }
    } catch (Exception $e) {
        $logger->debug("failed to query, sql=$sql");
        $logger->info($e->getMessage());
    }
    return $result;
}

function mysqli_prepared_select_column_auto_param($sql, $field = 0, ...$params) {
    $result = mysqli_prepared_query_auto_param($sql, $params);
    return mysqli_select_result($result, $field);
}

function mysqli_select_result($result, $field = 0) {
    if ($result) {
        return mysqli_fetch_array($result)[$field] ?? null;
    }
    return null;
}

function mysqli_prepared_execute_auto_param($sql, ...$params) {
  global $insightDBLink;
  global $logger;
  $result = false;
  try {

    if($stmt = mysqli_prepare($insightDBLink, $sql)) {
      if ($params) {
        $flatten_params = array_flatten($params);

        $bindParamsMethod = new ReflectionMethod('mysqli_stmt', 'bind_param');
        $bindParamsReferences = [];

        $typeDefinitionString = str_repeat("s", count($flatten_params));
        foreach ($flatten_params as $key => $value) {
          $bindParamsReferences[$key] = &$flatten_params[$key];
        }
        array_unshift($bindParamsReferences, $typeDefinitionString);
        $bindParamsMethod->invokeArgs($stmt, $bindParamsReferences);
          if ( $stmt === false ) {
              $logger->debug("failed to bind params");
              log_array($params);
              log_sql($sql);
          }
      }
      if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
      }
      if (!$result && mysqli_stmt_errno($stmt) == 0) {
        $result = true;
      }
      mysqli_stmt_close($stmt);
    }
  } catch (Exception $e) {
    $logger->debug("failed to query, sql=$sql");
    $logger->info($e->getMessage());
  }
  return $result;
}

function mysql_escape($str) {
    global $insightDBLink;
    if ($str && is_string($str)) {
        return mysqli_real_escape_string($insightDBLink, $str);
    }
    return $str;
}

function array_flatten_iterator (array $array) {
  foreach ($array as $value) {
    if (is_array($value)) {
      yield from array_flatten_iterator($value);
    } else {
      yield $value;
    }
  }
}

function array_flatten (array $array) {
  return iterator_to_array(array_flatten_iterator($array), false);
}

function log_sql($sql) {
    global $logger;
    $logger->debug(str_replace("\n", "", $sql));
}

function log_array($array) {
  global $logger;
  $arrayString = print_r($array, true);
  $logger->debug(str_replace("\n", "", $arrayString));
}

function bool_to_string($bool) {
  return json_encode($bool);
}

function split_to_array($str) {
    if ($str) {
        return preg_split("{,}", $str);
    }
    return [];
}
